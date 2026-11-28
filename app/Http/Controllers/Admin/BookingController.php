<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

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

        $bookings = $bookings->paginate(5)->withQueryString();

        return view('admin.bookings.index', compact(
            'bookings',
            'sortDirection'
        ));
    }

    public function cancel($id)
    {
        $updated = Booking::whereKey($id)
            ->whereIn('status', ['confirmed', 'waiting'])
            ->update([
                'status' => 'cancelled',
                'cancellation_time' => now(),
            ]);

        if (!$updated) {
            return back()->with('error', 'This booking cannot be cancelled.');
        }

        return back()->with('success', 'Booking cancelled successfully.');
    }
}