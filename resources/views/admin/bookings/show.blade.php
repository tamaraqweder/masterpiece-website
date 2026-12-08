@extends('layouts.dashboard')

@section('title', 'Booking Details')

@section('content')

@php

    $slot = $booking->timeSlot;

    $start = $slot?->start_at
        ? \Carbon\Carbon::parse($slot->start_at)
        : null;

    $end = $slot?->end_at
        ? \Carbon\Carbon::parse($slot->end_at)
        : null;

    $visitorDetails = [
        'Visitor Name' => $booking->user?->name,
        'Email Address' => $booking->user?->email,
        'Phone Number' => $booking->user?->phone,
    ];

    $bookingDetails = [
        'Booking Number' => $booking->booking_number,
        'Visit Date' => $start?->format('d/m/Y'),
        'Start Time' => $start?->format('h:i A'),
        'End Date' => $end?->format('d/m/Y'),
        'End Time' => $end?->format('h:i A'),
        'Visitor Count' => $booking->visitor_count,
        'Total Price' => number_format($booking->total_price, 3).' JOD',
        'Status' => ucfirst($booking->status),
    ];

    $timeline = [
        'Booking Created' => $booking->created_at?->format('d/m/Y h:i A'),
        'Check-in Time' => $booking->check_in_time?->format('d/m/Y h:i A'),
        'Entry Time' => $booking->entry_time?->format('d/m/Y h:i A'),
        'Completion Time' => $booking->completion_time?->format('d/m/Y h:i A'),
        'Cancellation Time' => $booking->cancellation_time?->format('d/m/Y h:i A'),
    ];

@endphp

<div class="bookings-page">

    <div class="nx-page-header">
        <h1>Booking Details</h1>
        <p>View complete booking information.</p>
    </div>

    <a href="{{ route('admin.bookings.index') }}"
       class="admin-action-btn action-view">
        Back to Bookings
    </a>

    <div class="admin-details-card">

        <div class="admin-details-header">

            <div>
                <h2>Booking Information</h2>

                <span class="booking-status status-{{ $booking->status }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>

        </div>

        <div class="admin-details-grid">

            @foreach($bookingDetails as $label => $value)

                <div class="admin-detail-item">
                    <label>{{ $label }}</label>
                    <strong>{{ $value ?? 'Not available' }}</strong>
                </div>

            @endforeach

        </div>

    </div>

    <div class="admin-details-card">

        <div class="admin-details-header">
            <h2>Visitor Information</h2>
        </div>

        <div class="admin-details-grid">

            @foreach($visitorDetails as $label => $value)

                <div class="admin-detail-item">
                    <label>{{ $label }}</label>
                    <strong>{{ $value ?: 'Not provided' }}</strong>
                </div>

            @endforeach

        </div>

    </div>

    <div class="admin-details-card">

        <div class="admin-details-header">
            <h2>Booking Timeline</h2>
        </div>

        <div class="admin-details-grid">

            @foreach($timeline as $label => $value)

                <div class="admin-detail-item">
                    <label>{{ $label }}</label>
                    <strong>{{ $value ?? 'Not recorded' }}</strong>
                </div>

            @endforeach

        </div>

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/bookings.css') }}">
@endpush
