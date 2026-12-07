@extends('layouts.staff')

@section('title', 'Booking Details')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/staff/queue.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/staff/bookings.css') }}">
@endpush

@section('content')

<div class="page-heading">

    <div>
        <span class="eyebrow">STAFF PORTAL</span>
        <h1>Booking Details</h1>
        <p>View visitor and booking information.</p>
    </div>

    <a href="{{ route('staff.bookings.index') }}"
       class="queue-btn secondary">

        Back to Bookings

    </a>

</div>


{{-- Booking Summary --}}

<div class="table-card booking-summary">

    <div>

        <p>Booking Number</p>

        <h2>{{ $booking->booking_number }}</h2>

    </div>

    <span class="status {{ $booking->status }}">
        {{ ucfirst($booking->status) }}
    </span>

</div>


{{-- Visitor & Booking Information --}}

<div class="booking-details-grid">

    <div class="table-card">

        <div class="section-heading">
            <h2>Visitor Information</h2>
        </div>

        <div class="detail-item">
            <span>Full Name</span>
            <strong>
                {{ $booking->user?->name ?? 'Unavailable' }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Email Address</span>
            <strong>
                {{ $booking->user?->email ?? '-' }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Phone Number</span>
            <strong>
                {{ $booking->user?->phone ?? '-' }}
            </strong>
        </div>

    </div>


    <div class="table-card">

        <div class="section-heading">
            <h2>Booking Information</h2>
        </div>

        <div class="detail-item">
            <span>Number of Visitors</span>
            <strong>{{ $booking->visitor_count }}</strong>
        </div>

        <div class="detail-item">
            <span>Total Price</span>
            <strong>
                {{ number_format($booking->total_price, 3) }} JOD
            </strong>
        </div>

        <div class="detail-item">
            <span>Visit Start</span>
            <strong>
                {{ $booking->timeSlot?->start_at ?? '-' }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Visit End</span>
            <strong>
                {{ $booking->timeSlot?->end_at ?? '-' }}
            </strong>
        </div>

    </div>

</div>


{{-- Ticket Details --}}

<div class="table-card booking-section">

    <div class="section-heading">
        <h2>Ticket Details</h2>
        <p>Tickets included in this booking.</p>
    </div>

    <div class="table-responsive">

        <table>

            <thead>
                <tr>
                    <th>Ticket Type</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

                @forelse($booking->bookingTickets as $ticket)

                    <tr>

                        <td>
                            {{ $ticket->ticketType?->name ?? 'Unavailable' }}
                        </td>

                        <td>{{ $ticket->quantity }}</td>

                        <td>
                            {{ number_format($ticket->unit_price, 3) }} JOD
                        </td>

                        <td>
                            {{ number_format($ticket->subtotal, 3) }} JOD
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="empty-state">
                            No ticket details available.
                        </td>
                    </tr>

                @endforelse

            </tbody>

            <tfoot>

                <tr>
                    <th colspan="3">Total Price</th>

                    <th>
                        {{ number_format($booking->total_price, 3) }} JOD
                    </th>
                </tr>

            </tfoot>

        </table>

    </div>

</div>


{{-- Visit Timeline --}}

<div class="table-card booking-section">

    <div class="section-heading">
        <h2>Visit Timeline</h2>
        <p>Track the booking lifecycle.</p>
    </div>

    <div class="timeline">

        @php

            $events = [
                'Booking Created' => $booking->created_at,
                'Scheduled Visit' => $booking->timeSlot?->start_at,
                'Checked In' => $booking->check_in_time,
                'Entered Museum' => $booking->entry_time,
                'Visit Completed' => $booking->completion_time,
                'Booking Cancelled' => $booking->cancellation_time,
            ];

        @endphp

        @foreach($events as $label => $time)

            <div class="timeline-item {{ $time ? 'recorded' : '' }}">

                <div class="timeline-dot"></div>

                <div class="timeline-content">

                    <strong>{{ $label }}</strong>

                    <p>{{ $time ?? 'Not recorded' }}</p>

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection