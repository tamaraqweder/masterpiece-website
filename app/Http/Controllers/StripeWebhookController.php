<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

            if ($session->payment_status !== 'paid') {
                return response()->json(['received' => true]);
            }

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

                if ($session->amount_total != $amount ||
                    $session->currency !== 'jod') {

                    throw new \RuntimeException(
                        'Payment amount or currency mismatch.'
                    );
                }

                $payment = Payment::where('booking_id', $booking->id)
                    ->firstOrFail();

                if ($payment->status === 'paid') {
                    return;
                }

                $payment->update([
                    'stripe_payment_intent_id' => $session->payment_intent,
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                if ($booking->status !== 'pending' ||
                    $booking->payment_expires_at->isPast()) {

                    \Illuminate\Support\Facades\Log::warning(
                        'Paid booking requires reconciliation',
                        ['booking_id' => $booking->id]
                    );

                    return;
                }

                $booking->update([
                    'status' => 'confirmed',
                    'qr_code_token' => Str::random(64),
                ]);
            });
        }

        return response()->json([
            'received' => true
        ]);
    }
}