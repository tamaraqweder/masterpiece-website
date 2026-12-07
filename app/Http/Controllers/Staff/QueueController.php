<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'date' => 'nullable|date_format:Y-m-d',
            'status' => 'nullable|in:all,waiting,inside',
            'sort' => 'nullable|in:asc,desc',
        ]);

        $search = $request->input('search');
        $date = $request->input('date');
        $status = $request->input('status', 'all');
        $sort = $request->input('sort', 'asc');

        $query = Booking::with(['user', 'timeSlot']);

        // Search

        if ($search) {

            $query->where(function ($q) use ($search) {

                $q->where('booking_number', 'like', "%{$search}%")

                  ->orWhereHas('user', function ($user) use ($search) {

                      $user->where('name', 'like', "%{$search}%");

                  });
            });
        }

        // Visit Date Filter

        if ($date) {

            $query->whereHas('timeSlot', function ($q) use ($date) {

                $q->whereDate('start_at', $date);

            });
        }

        // Status Filter

        if ($status !== 'all') {

            $query->where('status', $status);
        }

        // Waiting Bookings

        $waitingBookings = (clone $query)
            ->where('status', 'waiting')
            ->orderBy('check_in_time', $sort)
            ->paginate(5, ['*'], 'waiting_page')
            ->withQueryString();

        // Inside Bookings

        $insideBookings = (clone $query)
            ->where('status', 'inside')
            ->orderBy('entry_time', $sort)
            ->paginate(5, ['*'], 'inside_page')
            ->withQueryString();

        // Statistics

        $waitingCount = Booking::where('status', 'waiting')
            ->count();

        $waitingVisitors = Booking::where('status', 'waiting')
            ->sum('visitor_count');

        $insideCount = Booking::where('status', 'inside')
            ->count();

        $insideVisitors = Booking::where('status', 'inside')
            ->sum('visitor_count');

        return view('staff.queue.index', compact(
            'waitingBookings',
            'insideBookings',
            'waitingCount',
            'waitingVisitors',
            'insideCount',
            'insideVisitors',
            'search',
            'date',
            'status',
            'sort'
        ));
    }


    // Allow Entry

    public function allowEntry($id)
    {
        $booking = Booking::findOrFail($id);

        $updated = Booking::where('id', $booking->id)
            ->where('status', 'waiting')
            ->update([
                'status' => 'inside',
                'entry_time' => now(),
            ]);

        if (!$updated) {

            return redirect()
                ->route('staff.queue.index')
                ->withErrors([
                    'booking' => 'This booking is not eligible for entry.'
                ]);
        }

        return redirect()
            ->route('staff.queue.index')
            ->with('success', 'Visitor entry confirmed successfully.');
    }


    // Complete Visit

    public function completeVisit($id)
    {
        $booking = Booking::findOrFail($id);

        $updated = Booking::where('id', $booking->id)
            ->where('status', 'inside')
            ->update([
                'status' => 'completed',
                'completion_time' => now(),
            ]);

        if (!$updated) {

            return redirect()
                ->route('staff.queue.index')
                ->withErrors([
                    'booking' => 'This visit cannot be completed.'
                ]);
        }

        return redirect()
            ->route('staff.queue.index')
            ->with('success', 'Visit completed successfully.');
    }
}