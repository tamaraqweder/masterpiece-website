@extends('layouts.dashboard')

@section('title', 'Ticket Type Details')

@section('content')

<div class="tickets-page">

    <div class="nx-page-header">
        <h1>Ticket Type Details</h1>
        <p>View complete ticket information.</p>
    </div>

    <a href="{{ route('admin.ticket-types.index') }}"
       class="admin-action-btn action-view">
        Back to Ticket Types
    </a>

    <div class="admin-details-card">

        <div class="admin-details-header">

            <div>
                <h2>{{ $ticket->name }}</h2>

                <span class="ticket-status {{ $ticket->is_active ? 'status-active' : 'status-inactive' }}">
                    {{ $ticket->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

        </div>

        <div class="admin-details-grid">

            <div class="admin-detail-item">
                <label>Ticket Name</label>
                <strong>{{ $ticket->name }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Price</label>
                <strong>{{ number_format($ticket->price, 3) }} JOD</strong>
            </div>

            <div class="admin-detail-item">
                <label>Status</label>
                <strong>{{ $ticket->is_active ? 'Active' : 'Inactive' }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Created At</label>
                <strong>{{ $ticket->created_at?->format('Y-m-d H:i') ?? 'Not available' }}</strong>
            </div>

            <div class="admin-detail-item" style="grid-column: 1 / -1;">
                <label>Description</label>
                <strong>{{ $ticket->description ?: 'No description provided' }}</strong>
            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/ticket-types.css') }}">
@endpush
