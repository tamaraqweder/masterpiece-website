<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\TimeSlot;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $sortDirection = $request->input('sortDirection', 'desc');

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $bookings = Booking::with(['user', 'timeSlot'])
            ->orderBy('created_at', $sortDirection)
            ->orderBy('id', $sortDirection);

        if ($request->filled('search')) {
            $search = $request->search;

            $bookings->where(function ($booking) use ($search) {
                $booking->where('booking_number', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', '%'.$search.'%');
                    });
            });
        }

        if ($request->filled('status')) {
            $bookings->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $bookings->whereHas('timeSlot', function ($slot) use ($request) {
                $slot->whereDate('start_at', $request->date);
            });
        }

        $bookings = $bookings->paginate(in_array(request()->integer("per_page", 5), [5, 10, 25, 50], true) ? request()->integer("per_page", 5) : 5)->withQueryString();

        return view('admin.bookings.index', compact(
            'bookings',
            'sortDirection'
        ));
    }

    public function show($id)
    {
        $booking = Booking::with(['user', 'timeSlot'])
            ->findOrFail($id);

        return view('admin.bookings.show', compact('booking'));
    }

public function cancel($id)
{
    $updated = DB::transaction(function () use ($id) {

        $booking = Booking::findOrFail($id);

        TimeSlot::where('id', $booking->time_slot_id)
            ->lockForUpdate()
            ->firstOrFail();

        $booking = Booking::lockForUpdate()
            ->findOrFail($id);

        if (!in_array($booking->status, ['confirmed', 'waiting'])) {
            return false;
        }

        $booking->update([
            'status' => 'cancelled',
            'cancellation_time' => now(),
        ]);

        // Send Notification

        app(NotificationService::class)->send(
            $booking->user_id,
            'Booking Cancelled',
            'Your booking has been cancelled by the museum administration. Booking number: '
            . $booking->booking_number,
            'booking',
            $booking->id
        );

        return true;
    });

    if (!$updated) {
        return back()->with('error', 'This booking cannot be cancelled.');
    }

    return back()->with('success', 'Booking cancelled successfully.');
}
}