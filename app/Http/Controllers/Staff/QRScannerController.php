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
        $validated = $request->validate([
            'code' => 'required|string|max:255',
        ]);

        $code = trim($validated['code']);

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
}