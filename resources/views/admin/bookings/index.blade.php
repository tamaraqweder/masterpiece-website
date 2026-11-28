@extends('layouts.dashboard')

@section('title', 'Manage Bookings')

@section('content')

<div class="bookings-page">

    <div class="nx-page-header">
        <h1>Manage Bookings</h1>
        <p>View and manage museum visitor bookings.</p>
    </div>

    <div class="bookings-panel" id="bookingsPanel">

        @if(session('success'))
            <p class="mvc-success">{{ session('success') }}</p>
        @endif

        @if(session('error'))
            <p class="mvc-error">{{ session('error') }}</p>
        @endif

        <h3>All Bookings</h3>

        <form method="GET"
              action="{{ route('admin.bookings.index') }}"
              id="filterForm" class="bookings-filters">

            <div class="booking-field">
                <label for="search">Search</label>
                <input type="text" id="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Booking number or visitor name">
            </div>

            <div class="booking-field">
                <label for="filterDate">Visit Date</label>
                <input type="date" id="filterDate"
                       name="date" value="{{ request('date') }}">
            </div>

            <div class="booking-field">

                <label for="filterStatus">Status</label>

                <select id="filterStatus" name="status">

                    <option value="">All Statuses</option>

                    @foreach(['confirmed', 'waiting', 'inside', 'completed', 'cancelled', 'absent'] as $status)

                        <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                            {{ ucfirst($status) }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="booking-field">

                <label for="sortDirection">Sort By</label>

                <select id="sortDirection" name="sortDirection">
                    <option value="desc" @selected($sortDirection === 'desc')>
                        Newest First
                    </option>
                    <option value="asc" @selected($sortDirection === 'asc')>
                        Oldest First
                    </option>
                </select>

            </div>

            <div class="booking-filter-actions">

                <button type="submit" class="apply-btn">Filter</button>

                <a href="{{ route('admin.bookings.index') }}"
                   class="reset-btn">Reset</a>

            </div>

        </form>

        <div class="bookings-table-wrapper">

            <table class="bookings-table">

                <thead>
                    <tr>
                        <th>Booking No.</th>
                        <th>Visitor</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Visitors</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="bookingsTable">

                    @forelse($bookings as $booking)

                        @php
                            $slot = $booking->timeSlot;

                            $start = $slot?->start_at
                                ? \Carbon\Carbon::parse($slot->start_at)
                                : null;

                            $end = $slot?->end_at
                                ? \Carbon\Carbon::parse($slot->end_at)
                                : null;
                        @endphp

                        <tr>

                            <td data-label="Booking No.">
                                {{ $booking->booking_number }}
                            </td>

                            <td data-label="Visitor">
                                {{ $booking->user?->name ?? '-' }}
                            </td>

                            <td data-label="Date">
                                {{ $start?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td data-label="Start Time">
                                {{ $start?->format('h:i A') ?? '-' }}
                            </td>

                            <td data-label="End Time">
                                {{ $end?->format('h:i A') ?? '-' }}

                                @if($start && $end && !$start->isSameDay($end))
                                    - {{ $end->format('d/m/Y') }}
                                @endif
                            </td>

                            <td data-label="Visitors">
                                {{ $booking->visitor_count }}
                            </td>

                            <td data-label="Total Price" class="mvc-price">
                                {{ number_format($booking->total_price, 3) }} JOD
                            </td>

                            <td data-label="Status">

                                <span class="booking-status status-{{ $booking->status }}">
                                    {{ ucfirst($booking->status) }}
                                </span>

                            </td>

                            <td data-label="Actions" class="booking-actions">

                                <button type="button"
                                        class="view-btn"
                                        data-dialog="booking-{{ $booking->id }}">
                                    View
                                </button>

                                @if(in_array($booking->status, ['confirmed', 'waiting']))

                                    <form method="POST"
                                          class="cancel-booking-form"
                                          action="{{ route('admin.bookings.cancel', $booking->id) }}">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="cancel-btn">
                                            Cancel
                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">No bookings found.</td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="bookings-pagination">

            <span id="paginationInfo">
                Total bookings: {{ $bookings->total() }}
            </span>

            <div id="paginationLinks">

                @if($bookings->lastPage() > 1)

                    @for($page = 1; $page <= $bookings->lastPage(); $page++)

                        <a href="{{ $bookings->url($page) }}"
                           class="{{ $page === $bookings->currentPage() ? 'active' : '' }}">
                            {{ $page }}
                        </a>

                    @endfor

                @endif

            </div>

        </div>

    </div>

    @foreach($bookings as $booking)

        @php
            $slot = $booking->timeSlot;

            $start = $slot?->start_at
                ? \Carbon\Carbon::parse($slot->start_at)
                : null;

            $end = $slot?->end_at
                ? \Carbon\Carbon::parse($slot->end_at)
                : null;

            $details = [
                'Booking Number' => $booking->booking_number,
                'Visitor Name' => $booking->user?->name,
                'Email' => $booking->user?->email,
                'Phone' => $booking->user?->phone,
                'Visit Date' => $start?->format('d/m/Y'),
                'Start Time' => $start?->format('h:i A'),
                'End Date' => $end?->format('d/m/Y'),
                'End Time' => $end?->format('h:i A'),
                'Visitor Count' => $booking->visitor_count,
                'Total Price' => number_format($booking->total_price, 3).' JOD',
                'Status' => ucfirst($booking->status),
                'Check-in Time' => $booking->check_in_time?->format('d/m/Y h:i A'),
                'Entry Time' => $booking->entry_time?->format('d/m/Y h:i A'),
                'Completion Time' => $booking->completion_time?->format('d/m/Y h:i A'),
                'Cancellation Time' => $booking->cancellation_time?->format('d/m/Y h:i A'),
            ];
        @endphp

        <dialog id="booking-{{ $booking->id }}" class="booking-modal">

            <div class="booking-modal-header">

                <h3>Booking Details</h3>

                <button type="button"
                        class="modal-close"
                        data-close-dialog
                        aria-label="Close">&times;</button>

            </div>

            <div class="booking-details">

                @foreach($details as $label => $value)

                    <div class="booking-detail-item">

                        <span>{{ $label }}</span>

                        <strong class="{{ in_array($label, ['Status', 'Total Price']) ? 'mvc-translate' : '' }}">
                            {{ $value ?? '-' }}
                        </strong>

                    </div>

                @endforeach

            </div>

            <div class="booking-modal-footer">

                <button type="button" class="reset-btn" data-close-dialog>
                    Close
                </button>

            </div>

        </dialog>

    @endforeach

</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/bookings.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin/bookings.js') }}" defer></script>
@endpush