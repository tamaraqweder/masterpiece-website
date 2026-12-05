<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\NotificationService;

class MyBookingController extends Controller
{
    // 1. Display My Bookings

    public function index(Request $request)
    {
        $query = Booking::where('user_id', Auth::id())
            ->with(['timeSlot', 'bookingTickets.ticketType', 'payments']);

        $status = $request->input('status', 'all');

        $allowedStatuses = [
            'pending',
            'confirmed',
            'waiting',
            'inside',
            'completed',
            'cancelled',
            'absent'
        ];

        if (in_array($status, $allowedStatuses, true)) {

            $query->where('status', $status);

        } else {

            $status = 'all';
        }

        $bookings = $query->latest()
            ->paginate(5)
            ->withQueryString();

        // Booking Statistics

        $totalBookings = Booking::where('user_id', Auth::id())
            ->count();

        $pendingBookings = Booking::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->count();

        $confirmedBookings = Booking::where('user_id', Auth::id())
            ->where('status', 'confirmed')
            ->count();

        $completedBookings = Booking::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->count();

        $cancelledBookings = Booking::where('user_id', Auth::id())
            ->where('status', 'cancelled')
            ->count();

        return view('visitor.my-bookings.index', compact(
            'bookings',
            'status',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'completedBookings',
            'cancelledBookings'
        ));
    }


    // 2. Display Booking Details

    public function show($id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->with([
                'timeSlot',
                'bookingTickets.ticketType',
                'payments'
            ])
            ->firstOrFail();

        return view('visitor.my-bookings.show', compact(
            'booking'
        ));
    }


    // 3. Cancel Unpaid Booking

   public function cancel($id)
{
    DB::transaction(function () use ($id) {

        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        TimeSlot::where('id', $booking->time_slot_id)
            ->lockForUpdate()
            ->firstOrFail();

        $booking = Booking::where('id', $id)
            ->where('user_id', Auth::id())
            ->lockForUpdate()
            ->firstOrFail();

        if ($booking->status !== 'pending') {
            abort(422, 'This booking cannot be cancelled.');
        }

        if ($booking->payments()->exists()) {
            abort(422, 'This booking requires payment verification.');
        }

        $booking->update([
            'status' => 'cancelled',
            'cancellation_time' => now()
        ]);

        // Send Notification

        app(NotificationService::class)->send(
            $booking->user_id,
            'Booking Cancelled',
            'You have cancelled your booking: ' . $booking->booking_number,
            'booking',
            $booking->id
        );
    });

    return redirect()
        ->route('visitor.my-bookings.index')
        ->with('success', 'Booking cancelled successfully.');
}
}