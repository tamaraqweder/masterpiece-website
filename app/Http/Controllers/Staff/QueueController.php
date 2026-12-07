<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class QueueController extends Controller
{
    // 1. Display Queue Management

    public function index()
    {
        $waitingBookings = Booking::with([
            'user',
            'timeSlot'
        ])
        ->where('status', 'waiting')
        ->orderBy('check_in_time', 'asc')
        ->paginate(5, ['*'], 'waiting_page');


        $insideBookings = Booking::with([
            'user',
            'timeSlot'
        ])
        ->where('status', 'inside')
        ->orderBy('entry_time', 'asc')
        ->paginate(5, ['*'], 'inside_page');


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
            'insideVisitors'
        ));
    }


    // 2. Allow Visitor Entry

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


    // 3. Complete Visitor Visit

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