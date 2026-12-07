<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class QRScannerController extends Controller
{
    // 1. Display Scanner Page

    public function index()
    {
        return view('staff.scanner.index');
    }

    // 2. Verify Booking

    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:255',
        ]);

        $code = trim($request->code);

        $booking = Booking::with([
            'user',
            'timeSlot',
            'bookingTickets.ticketType'
        ])
        ->where(function ($query) use ($code) {
            $query->where('qr_code_token', $code)
                ->orWhere('booking_number', $code);
        })
        ->first();

        if (!$booking) {
            return redirect()
                ->route('staff.scanner.index')
                ->withInput()
                ->withErrors([
                    'code' => 'Booking not found.'
                ]);
        }

        return view('staff.scanner.index', compact('booking'));
    }

    // 3. Check In Visitor

    public function checkIn($id)
    {
        $booking = Booking::findOrFail($id);

        $updated = Booking::where('id', $booking->id)
            ->where('status', 'confirmed')
            ->update([
                'status' => 'waiting',
                'check_in_time' => now(),
            ]);

        if (!$updated) {
            return redirect()
                ->route('staff.scanner.index')
                ->withErrors([
                    'code' => 'This booking cannot be checked in.'
                ]);
        }

        return redirect()
            ->route('staff.scanner.index')
            ->with('success', 'Visitor checked in successfully.');
    }
}