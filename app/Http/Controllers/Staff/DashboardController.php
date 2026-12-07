<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Today's Bookings

        $todayBookings = Booking::whereHas('timeSlot', function ($query) {

            $query->whereDate('start_at', today());

        });


        // 2. Total Bookings

        $totalBookings = (clone $todayBookings)->count();


        // 3. Confirmed Bookings

        $confirmedBookings = (clone $todayBookings)
            ->where('status', 'confirmed')
            ->count();


        // 4. Expected Visitors

        $expectedVisitors = (clone $todayBookings)
            ->where('status', 'confirmed')
            ->sum('visitor_count');


        // 5. Waiting Visitors

        $waitingVisitors = (clone $todayBookings)
            ->where('status', 'waiting')
            ->sum('visitor_count');


        // 6. Visitors Inside

        $insideVisitors = (clone $todayBookings)
            ->where('status', 'inside')
            ->sum('visitor_count');


        // 7. Completed Bookings

        $completedBookings = (clone $todayBookings)
            ->where('status', 'completed')
            ->count();


        // 8. Cancelled Bookings

        $cancelledBookings = (clone $todayBookings)
            ->where('status', 'cancelled')
            ->count();


        // 9. Absent Bookings

        $absentBookings = (clone $todayBookings)
            ->where('status', 'absent')
            ->count();


        // 10. Today's Bookings Table

        $bookings = (clone $todayBookings)
            ->with(['user', 'timeSlot'])
            ->latest()
            ->paginate(10);


        // 11. Return Dashboard

        return view('staff.dashboard', compact(
            'totalBookings',
            'confirmedBookings',
            'expectedVisitors',
            'waitingVisitors',
            'insideVisitors',
            'completedBookings',
            'cancelledBookings',
            'absentBookings',
            'bookings'
        ));
    }
}