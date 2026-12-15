<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TimeSlot;
use App\Models\TicketType;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Stripe\StripeClient;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Carbon\Carbon;
use App\Services\NotificationService;

class BookingController extends Controller
{
    // 1. Display available time slots and tickets

    public function index()
    {
        $timeSlots = TimeSlot::where('status', 'available')
            ->where('start_at', '>=', now()->addMinutes(45))
            ->orderBy('start_at')
            ->get();

        foreach ($timeSlots as $slot) {

            $slot->remaining_capacity =
                $this->getRemainingCapacity($slot);
        }

        $timeSlots = $timeSlots
            ->where('remaining_capacity', '>', 0)
            ->values();

        $ticketTypes = TicketType::where('is_active', true)
            ->get();

        return view('visitor.booking.index', compact(
            'timeSlots',
            'ticketTypes'
        ));
    }


    // 2. Calculate remaining capacity

    private function getRemainingCapacity($slot)
    {
        $bookedVisitors = Booking::where('time_slot_id', $slot->id)
            ->where(function ($query) {
                $query->whereIn('status', [
                    'confirmed',
                    'waiting',
                    'inside',
                    'completed'
                ])->orWhere(function ($pending) {
                    $pending->where('status', 'pending')
                        ->where('payment_expires_at', '>', now());
                });
            })
            ->sum('visitor_count');

        return max(0, $slot->capacity - $bookedVisitors);
    }


    // 3. Display booking summary

    public function summary(Request $request)
    {
        $request->validate([
            'time_slot_id' => 'required|integer',
            'tickets' => 'required|array|min:1',
            'tickets.*' => 'required|integer|min:0',
        ]);

        $slot = TimeSlot::where('id', $request->time_slot_id)
            ->where('status', 'available')
            ->where('start_at', '>=', now()->addMinutes(45))
            ->firstOrFail();

        $visitorCount = array_sum($request->tickets);

        if ($visitorCount == 0) {

            return back()->with(
                'error',
                __('visitor.select_ticket')
            );
        }

        if ($visitorCount > $this->getRemainingCapacity($slot)) {

            return back()->with(
                'error',
                __('visitor.capacity_unavailable')
            );
        }

        $totalPrice = 0;
        $bookingTickets = [];

        foreach ($request->tickets as $id => $quantity) {

            if ($quantity == 0) {
                continue;
            }

            $ticket = TicketType::where('is_active', true)
                ->findOrFail($id);

            $subtotal = round($ticket->price * $quantity, 3);

            $totalPrice += $subtotal;

            $bookingTickets[] = [
                'ticket_type_id' => $ticket->id,
                'name' => $ticket->name,
                'quantity' => $quantity,
                'unit_price' => $ticket->price,
                'subtotal' => $subtotal,
            ];
        }

        $totalPrice = round($totalPrice, 3);

        return view('visitor.booking.summary', compact(
            'slot',
            'visitorCount',
            'totalPrice',
            'bookingTickets'
        ));
    }


    // 4. Create pending booking
public function store(Request $request)
{
    $request->validate([
        'time_slot_id' => 'required|integer',
        'tickets' => 'required|array|min:1',
        'tickets.*' => 'required|integer|min:0',
    ]);

    $booking = DB::transaction(function () use ($request) {

        $slot = TimeSlot::where('id', $request->time_slot_id)
            ->where('status', 'available')
            ->where('start_at', '>=', now()->addMinutes(45))
            ->lockForUpdate()
            ->firstOrFail();

        $visitorCount = array_sum($request->tickets);

        if (
            $visitorCount == 0 ||
            $visitorCount > $this->getRemainingCapacity($slot)
        ) {
            throw ValidationException::withMessages([
                'tickets' => __('visitor.invalid_tickets')
            ]);
        }

        $expiresAt = now()->addMinutes(45);

        if ($expiresAt->gt(Carbon::parse($slot->start_at))) {

            throw ValidationException::withMessages([
                'time_slot_id' => __('visitor.later_slot')
            ]);
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'time_slot_id' => $slot->id,
            'booking_number' => 'CMJ-' . Str::uuid(),
            'visitor_count' => $visitorCount,
            'total_price' => 0,
            'status' => 'pending',
            'payment_expires_at' => $expiresAt,
        ]);

        $totalPrice = 0;

        foreach ($request->tickets as $id => $quantity) {

            if ($quantity == 0) {
                continue;
            }

            $ticket = TicketType::where('is_active', true)
                ->findOrFail($id);

            $subtotal = round($ticket->price * $quantity, 3);

            $booking->bookingTickets()->create([
                'ticket_type_id' => $ticket->id,
                'quantity' => $quantity,
                'unit_price' => $ticket->price,
                'subtotal' => $subtotal,
            ]);

            $totalPrice += $subtotal;
        }

        $booking->update([
            'total_price' => round($totalPrice, 3)
        ]);


        // Free Booking

        if ($booking->total_price == 0) {

            $booking->update([
                'status' => 'confirmed',
                'qr_code_token' => Str::random(64),
                'payment_expires_at' => null,
            ]);


            // Send Booking Notification

            app(NotificationService::class)->send(
                $booking->user_id,
                'Booking Confirmed',
                'Your museum booking has been confirmed. Booking number: ' . $booking->booking_number,
                'booking',
                $booking->id
            );
        }

        return $booking;
    });

    if ($booking->status === 'confirmed') {

        return redirect()->route(
            'visitor.booking.success',
            $booking->id
        );
    }

    return redirect()->route(
        'visitor.booking.checkout',
        $booking->id
    );
}


    // 5. Display checkout page

    public function checkout($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->whereFuture('payment_expires_at')
            ->with([
                'timeSlot',
                'bookingTickets.ticketType'
            ])
            ->firstOrFail();

        return view('visitor.booking.checkout', compact('booking'));
    }


    // 6. Stripe payment

   public function pay($id)
{
    try {

        $session = DB::transaction(function () use ($id) {

            $booking = Booking::where('id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $slot = TimeSlot::where('id', $booking->time_slot_id)
                ->where('status', 'available')
                ->whereFuture('start_at')
                ->lockForUpdate()
                ->firstOrFail();

            $booking = Booking::where('id', $id)
                ->where('user_id', Auth::id())
                ->where('status', 'pending')
                ->whereFuture('payment_expires_at')
                ->lockForUpdate()
                ->firstOrFail();


            // Validate payment expiration

            if (
                $booking->payment_expires_at->gt(Carbon::parse($slot->start_at))
            ) {

                throw ValidationException::withMessages([
                    'payment' => __('visitor.new_booking_required'),
                ]);
            }


            // Calculate Stripe amount

            $amount = (int) round($booking->total_price * 1000);

            if ($amount <= 0 || $amount % 10 !== 0) {

                throw ValidationException::withMessages([
                    'payment' => __('visitor.invalid_payment_amount'),
                ]);
            }


            // Create payment record

            $payment = Payment::firstOrCreate(
                ['booking_id' => $booking->id],
                [
                    'amount' => $booking->total_price,
                    'currency' => 'JOD',
                    'status' => 'pending',
                ]
            );

            if ($payment->status === 'paid') {

                throw ValidationException::withMessages([
                    'payment' => __('visitor.payment_completed'),
                ]);
            }

            $previousStatus = $payment->status;

            $payment->update([
                'status' => 'pending',
            ]);


            // Create Stripe Checkout Session

            $stripe = new StripeClient(
                config('services.stripe.secret')
            );

            try {

                return $stripe->checkout->sessions->create([

                    'allowed_payment_method_types' => ['card'],

                    'line_items' => [
                        [
                            'price_data' => [
                                'currency' => 'jod',

                                'product_data' => [
                                    'name' => 'CMJ Museum Visit',
                                ],

                                'unit_amount' => $amount,
                            ],

                            'quantity' => 1,
                        ],
                    ],

                    'mode' => 'payment',


                    'metadata' => [
                        'booking_id' => $booking->id,
                    ],

                    'success_url' => route(
                        'visitor.booking.success',
                        $booking->id
                    ),

                    'cancel_url' => route(
                        'visitor.booking.checkout',
                        $booking->id
                    ),

                ], [
                    'idempotency_key' => 'booking-' . $booking->id,
                ]);

            } catch (\Stripe\Exception\InvalidRequestException $e) {

                report($e);

                // Only mark a first, explicitly rejected attempt as failed

                if ($payment->wasRecentlyCreated ||
                    $previousStatus === 'failed') {

                    $payment->update([
                        'status' => 'failed',
                    ]);
                }

                return null;

            } catch (\Stripe\Exception\ApiErrorException $e) {

                report($e);

                // Keep uncertain payment attempts pending

                return null;
            }
        });

        if (!$session) {

            return back()->withErrors([
                'payment' => __('visitor.payment_start_failed'),
            ]);
        }

        return redirect()->away($session->url);

    } catch (\Stripe\Exception\ApiErrorException $e) {

        report($e);

        return back()->withErrors([
            'payment' => __('visitor.payment_unavailable'),
        ]);
    }
}
    // 7. Display payment result

    public function success($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->with([
                'timeSlot',
                'bookingTickets.ticketType',
                'payments'
            ])
            ->firstOrFail();

        return view('visitor.booking.success', compact('booking'));
    }


    // 8. Generate QR Code

    public function generateQrCode($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->whereIn('status', [
                'confirmed',
                'waiting',
                'inside'
            ])
            ->whereNotNull('qr_code_token')
            ->firstOrFail();

        $qrCode = new QrCode(
            data: $booking->qr_code_token
        );

        $writer = new SvgWriter();

        $result = $writer->write($qrCode);

        return response($result->getString())
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'private, no-store');
    }
}
