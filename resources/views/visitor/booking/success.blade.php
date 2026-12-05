@extends('layouts.visitor')

@section('title', 'Your Ticket')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/ticket.css') }}">
@endpush

@section('content')

<div class="booking-container visitor-page ticket-page">

    <div class="booking-details result-card">

        @if($booking->status === 'confirmed')

            <div class="result-icon success-icon">✓</div>

            <h1>Booking Confirmed!</h1>

            @if($booking->total_price == 0)

                <p>Your free booking has been confirmed successfully.</p>

            @else

                <p>Your payment was completed successfully.</p>

            @endif

            <p>We look forward to welcoming you!</p>

        @elseif($booking->status === 'pending')

            <div class="result-icon pending-icon">...</div>

            <h1>Payment Processing</h1>

            <p>We are waiting for payment confirmation.</p>

            <a href="{{ route('visitor.booking.success', $booking->id) }}"
               class="booking-back">
                Refresh Status
            </a>

        @elseif($booking->status === 'cancelled')

            <h1>Booking Cancelled</h1>

            <p>This booking is no longer active.</p>

            <p>If you completed a payment, please contact support.</p>

        @else

            <h1>Booking Details</h1>

        @endif

        <div class="result-details">

            <p>
                <strong>Booking Number:</strong>
                {{ $booking->booking_number }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ ucfirst($booking->status) }}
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
                <strong>Visitors:</strong>
                {{ $booking->visitor_count }}
            </p>

            <p>
                <strong>Total:</strong>
                {{ number_format($booking->total_price, 3) }} JOD
            </p>

        </div>

        @if(in_array($booking->status, ['confirmed', 'waiting', 'inside'])
            && $booking->qr_code_token)

            <div class="qr-container">

                <h2>Your QR Code</h2>

                <img src="{{ route('visitor.booking.qr-code', $booking->id) }}"
                     alt="Booking QR Code">

                <p>Present this QR Code at the museum entrance.</p>

            </div>

        @endif

        <a href="{{ route('visitor.home') }}"
           class="booking-btn">
            Back to Home
        </a>

    </div>

</div>

@endsection