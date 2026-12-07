<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class QueueController extends Controller
{
    // 1. Display Queue Management

    public function index()
    {
        // Waiting Bookings

        $waitingBookings = Booking::with([
            'user',
            'timeSlot'
        ])
        ->where('status', 'waiting')
        ->orderBy('check_in_time', 'asc')
        ->paginate(5, ['*'], 'waiting_page');


        // Inside Bookings

        $insideBookings = Booking::with([
            'user',
            'timeSlot'
        ])
        ->where('status', 'inside')
        ->orderBy('entry_time', 'asc')
        ->paginate(5, ['*'], 'inside_page');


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
            'insideVisitors'
        ));
    }
}