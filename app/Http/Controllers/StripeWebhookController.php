<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\TimeSlot;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function webhook(Request $request)
    {
        try {

            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature'),
                config('services.stripe.webhook_secret')
            );

        } catch (\Exception $e) {

            return response()->json([
                'message' => 'Invalid webhook'
            ], 400);
        }

        if ($event->type === 'checkout.session.completed') {

            $session = $event->data->object;

            if ($session->payment_status === 'paid') {

                $this->confirmPayment($session);
            }
        }

        return response()->json([
            'received' => true
        ]);
    }


    // Confirm successful payment

    public function confirmPayment($session)
    {
        DB::transaction(function () use ($session) {

            $booking = Booking::findOrFail(
                $session->metadata->booking_id
            );

            TimeSlot::where('id', $booking->time_slot_id)
                ->lockForUpdate()
                ->firstOrFail();

            $booking = Booking::lockForUpdate()
                ->findOrFail($booking->id);

            $amount = (int) round(
                $booking->total_price * 1000
            );

            if ($session->payment_status !== 'paid' ||
                $session->amount_total != $amount ||
                $session->currency !== 'jod' ||
                empty($session->payment_intent)) {

                throw new \RuntimeException(
                    'Invalid payment details.'
                );
            }

            $payment = Payment::where(
                'booking_id',
                $booking->id
            )->firstOrFail();

            if ($payment->status === 'paid' &&
                $payment->stripe_payment_intent_id !==
                $session->payment_intent) {

                throw new \RuntimeException(
                    'Different payment already recorded.'
                );
            }

            if ($payment->status !== 'paid') {

                $payment->update([
                    'stripe_payment_intent_id' =>
                        $session->payment_intent,

                    'status' => 'paid',
                    'paid_at' => now(),
                ]);


                // Payment Notification

                app(NotificationService::class)->send(
                    $booking->user_id,
                    'Payment Successful',
                    'Your payment of ' . $booking->total_price .
                    ' JOD has been received successfully.',
                    'payment',
                    $booking->id
                );
            }

            if ($booking->status === 'pending') {

                $booking->update([
                    'status' => 'confirmed',
                    'qr_code_token' => Str::random(64),
                ]);


                // Booking Notification

                app(NotificationService::class)->send(
                    $booking->user_id,
                    'Booking Confirmed',
                    'Your museum booking has been confirmed. Booking number: '
                    . $booking->booking_number,
                    'booking',
                    $booking->id
                );

            } elseif ($booking->status === 'cancelled') {

                Log::warning(
                    'Cancelled booking received payment',
                    ['booking_id' => $booking->id]
                );
            }
        });
    }
}