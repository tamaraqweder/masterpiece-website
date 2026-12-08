@extends('layouts.dashboard')

@section('title', 'Payment Details')

@section('content')

@php

    $paymentDetails = [
        'Payment ID' => $payment->id,
        'Booking Number' => $payment->booking?->booking_number,
        'Amount' => number_format($payment->amount, 3).' '.$payment->currency,
        'Status' => ucfirst($payment->status),
        'Stripe Payment ID' => $payment->stripe_payment_intent_id,
        'Paid At' => $payment->paid_at?->format('Y-m-d H:i'),
        'Created At' => $payment->created_at?->format('Y-m-d H:i'),
    ];

    $visitorDetails = [
        'Visitor Name' => $payment->booking?->user?->name,
        'Email Address' => $payment->booking?->user?->email,
        'Phone Number' => $payment->booking?->user?->phone,
    ];

@endphp

<div class="payments-page">

    <div class="nx-page-header">
        <h1>Payment Details</h1>
        <p>View complete payment information.</p>
    </div>

    <a href="{{ route('admin.payments.index') }}"
       class="admin-action-btn action-view">
        Back to Payments
    </a>

    <div class="admin-details-card">

        <div class="admin-details-header">

            <div>

                <h2>Payment Information</h2>

                <span class="payment-status status-{{ $payment->status }}">
                    {{ ucfirst($payment->status) }}
                </span>

            </div>

        </div>

        <div class="admin-details-grid">

            @foreach($paymentDetails as $label => $value)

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

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/payments.css') }}">
@endpush
