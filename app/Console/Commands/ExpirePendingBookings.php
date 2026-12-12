<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use App\Models\TimeSlot;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;
use App\Services\NotificationService;

class ExpirePendingBookings extends Command
{
    protected $signature = 'app:expire-pending-bookings';

    protected $description = 'Cancel expired unpaid bookings';

    public function handle()
    {
        $bookings = Booking::where('status', 'pending')
            ->wherePast('payment_expires_at')
            ->get();

        foreach ($bookings as $booking) {
            try {
                DB::transaction(function () use ($booking) {
                    TimeSlot::where('id', $booking->time_slot_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $booking = Booking::lockForUpdate()
                        ->findOrFail($booking->id);

                    if (
                        $booking->status !== 'pending' ||
                        !$booking->payment_expires_at ||
                        !$booking->payment_expires_at->isPast()
                    ) {
                        return;
                    }

                    $payment = $booking->payments()->first();

                    // No payment record: safe to cancel.
                    if (!$payment) {
                        $this->cancelBooking($booking);
                        return;
                    }

                    // Never cancel a paid booking.
                    if ($payment->status === 'paid') {
                        $this->warn('Paid booking skipped: ' . $booking->id);
                        return;
                    }

                    $stripe = new StripeClient(
                        config('services.stripe.secret')
                    );

                    $sessions = $stripe->checkout->sessions->all([
                        'created' => [
                            'gte' => $booking->created_at->timestamp,
                        ],
                        'limit' => 100,
                    ]);

                    $found = false;
                    $allExpired = true;

                    foreach ($sessions->autoPagingIterator() as $session) {
                        if (
                            ($session->metadata->booking_id ?? null)
                            != $booking->id
                        ) {
                            continue;
                        }

                        $found = true;

                        // A successful payment must be confirmed, not cancelled.
                        if ($session->payment_status === 'paid') {
                            app(StripeWebhookController::class)
                                ->confirmPayment($session);

                            return;
                        }

                        // Only expire an open, unpaid Checkout Session.
                        if (
                            $session->status === 'open' &&
                            $session->payment_status === 'unpaid'
                        ) {
                            $stripe->checkout->sessions->expire(
                                $session->id
                            );

                            $session = $stripe->checkout->sessions->retrieve(
                                $session->id
                            );
                        }

                        // Every matching session must be confirmed expired
                        // and unpaid before cancelling the booking.
                        if (
                            $session->status !== 'expired' ||
                            $session->payment_status !== 'unpaid'
                        ) {
                            $allExpired = false;
                        }
                    }

                    // No matching Stripe session is not proof of non-payment.
                    if (!$found) {
                        $this->warn(
                            'No Stripe session found; booking kept for review: '
                            . $booking->id
                        );
                        return;
                    }

                    if ($allExpired) {
                        $payment->update([
                            'status' => 'cancelled',
                        ]);

                        $this->cancelBooking($booking);
                        return;
                    }

                    $this->warn(
                        'Payment state is uncertain; booking kept: '
                        . $booking->id
                    );
                });
            } catch (\Throwable $e) {
                report($e);

                $this->error(
                    'Could not safely expire booking: ' . $booking->id
                );
            }
        }

        $this->info('Expired bookings checked.');

        return self::SUCCESS;
    }

    private function cancelBooking($booking)
    {
        $booking->update([
            'status' => 'cancelled',
            'cancellation_time' => now(),
        ]);

        app(NotificationService::class)->send(
            $booking->user_id,
            'Booking Cancelled',
            'Your booking has been cancelled because the payment time expired. Booking number: '
                . $booking->booking_number,
            'booking',
            $booking->id
        );

        $this->info('Booking cancelled: ' . $booking->id);
    }
}