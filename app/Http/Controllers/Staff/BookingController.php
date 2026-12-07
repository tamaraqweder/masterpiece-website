<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'status' => 'nullable|in:all,pending,confirmed,waiting,inside,completed,cancelled,absent',
            'date' => 'nullable|date_format:Y-m-d',
            'sort' => 'nullable|in:asc,desc',
        ]);

        $search = $request->input('search');
        $status = $request->input('status') ?? 'all';
        $date = $request->input('date');
        $sort = $request->input('sort') ?? 'desc';


        $query = Booking::with([
            'user',
            'timeSlot'
        ]);


        // Search

        if ($search !== null && $search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where('booking_number', 'like', "%{$search}%")

                  ->orWhereHas('user', function ($user) use ($search) {

                      $user->where('name', 'like', "%{$search}%");

                  });
            });
        }


        // Status Filter

        if ($status !== 'all') {

            $query->where('status', $status);
        }


        // Visit Date Filter

        if ($date) {

            $query->whereHas('timeSlot', function ($q) use ($date) {

                $q->whereDate('start_at', $date);

            });
        }


        // Sorting & Pagination

        $bookings = $query
            ->orderBy('created_at', $sort)
            ->orderBy('id', $sort)
            ->paginate(5)
            ->withQueryString();


        // Statistics

        $totalBookings = Booking::count();

        $confirmedCount = Booking::where('status', 'confirmed')
            ->count();

        $completedCount = Booking::where('status', 'completed')
            ->count();

        $cancelledCount = Booking::where('status', 'cancelled')
            ->count();


        return view('staff.bookings.index', compact(
            'bookings',
            'totalBookings',
            'confirmedCount',
            'completedCount',
            'cancelledCount',
            'search',
            'status',
            'date',
            'sort'
        ));
    }

    public function show($id)
{
    $booking = Booking::with([
        'user',
        'timeSlot',
        'bookingTickets.ticketType'
    ])->findOrFail($id);

    return view('staff.bookings.show', compact('booking'));
}
}