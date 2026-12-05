@extends('layouts.visitor')

@section('title', 'Checkout')

@section('content')

<div class="booking-container">

    <h1>Checkout</h1>

    <p>Complete your payment to confirm your visit.</p>

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif


    <div class="booking-notice">

        Your booking is temporarily reserved.

        <p>
            Reservation expires at:
            {{ $booking->payment_expires_at->format('d M Y - h:i A') }}
        </p>

        <p>
            Please start payment as soon as possible.
        </p>

    </div>


    <div class="booking-details">

        <h2>Booking Details</h2>

        <p>
            <strong>Booking Number:</strong>
            {{ $booking->booking_number }}
        </p>

        <p>
            <strong>Status:</strong>
            <span class="booking-status pending">
                {{ ucfirst($booking->status) }}
            </span>
        </p>

        <p>
            <strong>Visit Date:</strong>
            {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('d M Y') }}
        </p>

        <p>
            <strong>Visit Time:</strong>
            {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('h:i A') }}
        </p>

        <p>
            <strong>Total Visitors:</strong>
            {{ $booking->visitor_count }}
        </p>


        <h2>Tickets</h2>

        <div class="booking-table-wrapper">

            <table class="booking-table">

                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($booking->bookingTickets as $ticket)

                        <tr>
                            <td>{{ $ticket->ticketType->name ?? 'Ticket' }}</td>
                            <td>{{ $ticket->quantity }}</td>
                            <td>{{ number_format($ticket->subtotal, 3) }} JOD</td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="booking-total">

            Total: {{ number_format($booking->total_price, 3) }} JOD

        </div>

    </div>


    <form action="{{ route('visitor.booking.pay', $booking->id) }}"
          method="POST">

        @csrf

        <button type="submit" class="booking-btn">

            Pay with Stripe

        </button>

    </form>

</div>

@endsection