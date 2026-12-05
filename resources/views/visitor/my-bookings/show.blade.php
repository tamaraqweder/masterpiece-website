@extends('layouts.visitor')

@section('title', 'Booking Details')

@section('content')

<div class="booking-container">

    <h1>Booking Details</h1>

    <div class="booking-details">

        <h2>{{ $booking->booking_number }}</h2>

        <p>
            <strong>Status:</strong>
            {{ ucfirst($booking->status) }}
        </p>

        <p>
            <strong>Booking Date:</strong>
            {{ $booking->created_at->format('d M Y') }}
        </p>

        @if($booking->timeSlot)

            <p>
                <strong>Visit Date:</strong>
                {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('d M Y') }}
            </p>

            <p>
                <strong>Visit Time:</strong>

                {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('h:i A') }}

                -

                {{ \Carbon\Carbon::parse($booking->timeSlot->end_at)->format('h:i A') }}
            </p>

        @else

            <p>Visit time is unavailable.</p>

        @endif

        <p>
            <strong>Visitors:</strong>
            {{ $booking->visitor_count }}
        </p>

        <p>
            <strong>Total:</strong>
            {{ number_format($booking->total_price, 3) }} JOD
        </p>

    </div>


    {{-- Booking Tickets --}}

    <div class="booking-details">

        <h2>Tickets</h2>

        <table class="booking-table">

            <thead>

                <tr>
                    <th>Ticket Type</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>

            </thead>

            <tbody>

                @foreach($booking->bookingTickets as $ticket)

                    <tr>

                        <td>
                            {{ $ticket->ticketType?->name ?? 'Unavailable Ticket' }}
                        </td>

                        <td>{{ $ticket->quantity }}</td>

                        <td>
                            {{ number_format($ticket->unit_price, 3) }} JOD
                        </td>

                        <td>
                            {{ number_format($ticket->subtotal, 3) }} JOD
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>


    {{-- Payment Details --}}

    <div class="booking-details">

        <h2>Payment Details</h2>

        @if($booking->total_price == 0)

            <p>Free Booking — No payment required.</p>

        @else

            @forelse($booking->payments as $payment)

                <p>
                    <strong>Amount:</strong>
                    {{ number_format($payment->amount, 3) }}
                    {{ $payment->currency }}
                </p>

                <p>
                    <strong>Payment Status:</strong>
                    {{ ucfirst($payment->status) }}
                </p>

                @if($payment->paid_at)

                    <p>
                        <strong>Paid At:</strong>
                        {{ $payment->paid_at->format('d M Y, h:i A') }}
                    </p>

                @endif

            @empty

                <p>No payment recorded.</p>

            @endforelse

        @endif

    </div>


    {{-- QR Code --}}

    @if(in_array($booking->status, ['confirmed', 'waiting', 'inside'])
        && $booking->qr_code_token)

        <div class="booking-details">

            <div class="qr-container">

                <h2>Your QR Code</h2>

                <img src="{{ route('visitor.booking.qr-code', $booking->id) }}"
                     alt="Booking QR Code">

                <p>Present this QR Code at the museum entrance.</p>

            </div>

        </div>

    @endif


    {{-- Continue Payment --}}

    @if($booking->status === 'pending'
        && $booking->payment_expires_at
        && $booking->payment_expires_at->gte(now()->addMinutes(31)))

        <a href="{{ route('visitor.booking.checkout', $booking->id) }}"
           class="booking-back">

            Continue Payment

        </a>

    @endif


    {{-- Cancel Booking --}}

    @if($booking->status === 'pending'
        && $booking->payments->isEmpty())

        <form method="POST"
              action="{{ route('visitor.my-bookings.cancel', $booking->id) }}"
              onsubmit="return confirm('Are you sure you want to cancel this booking?')">

            @csrf
            @method('PATCH')

            <button type="submit" class="booking-btn">
                Cancel Booking
            </button>

        </form>

    @endif


    {{-- Back Button --}}

    <a href="{{ route('visitor.my-bookings.index') }}"
       class="booking-back">

        Back to My Bookings

    </a>

</div>

@endsection