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
    <div data-cmj-popup="success" hidden>
        {{ session('success') }}
    </div>
@endif

        @if(session('error'))
    <div data-cmj-popup="error" hidden>
        {{ session('error') }}
    </div>
@endif

        <h3>All Bookings</h3>

        <form method="GET"
              action="{{ route('admin.bookings.index') }}"
              id="filterForm"
              class="bookings-filters auto-filter-form">

            <div class="booking-field">
                <label for="search">Search</label>
                <input type="text"
                       id="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Booking number or visitor name">
            </div>

            <div class="booking-field">
                <label for="filterDate">Visit Date</label>
                <input type="date"
                       id="filterDate"
                       name="date"
                       value="{{ request('date') }}">
            </div>

            <div class="booking-field">
                <label for="filterStatus">Status</label>

                <select id="filterStatus" name="status">

                    <option value="">All Statuses</option>

                    @foreach(['pending', 'confirmed', 'waiting', 'inside', 'completed', 'cancelled', 'absent'] as $status)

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

                    <option value="desc"
                        @selected($sortDirection === 'desc')>
                        Newest First
                    </option>

                    <option value="asc"
                        @selected($sortDirection === 'asc')>
                        Oldest First
                    </option>

                </select>
            </div>

            <input type="hidden"
                   name="per_page"
                   value="{{ $bookings->perPage() }}">

            <div class="booking-filter-actions">
                <a href="{{ route('admin.bookings.index') }}"
                   class="reset-btn">
                    Reset
                </a>
            </div>

        </form>

        <div class="bookings-table-wrapper">

            <table class="bookings-table">

                <thead>
                    <tr>
                        <th>Booking No.</th>
                        <th>Visitor</th>
                        <th>Visit Date</th>
                        <th>Status</th>
                        <th class="admin-actions-cell">Actions</th>
                    </tr>
                </thead>

                <tbody id="bookingsTable">

                    @forelse($bookings as $booking)

                        <tr>

                            <td data-label="Booking No."
                                title="{{ $booking->booking_number }}">

                                {{ \Illuminate\Support\Str::limit($booking->booking_number, 12) }}

                            </td>

                            <td data-label="Visitor">
                                {{ $booking->user?->name ?? 'Not available' }}
                            </td>

                            <td data-label="Visit Date">

                                {{ $booking->timeSlot?->start_at
                                    ? \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('d/m/Y')
                                    : 'Not available' }}

                            </td>

                            <td data-label="Status">

                                <span class="booking-status status-{{ $booking->status }}">
                                    {{ ucfirst($booking->status) }}
                                </span>

                            </td>

                            <td data-label="Actions"
                                class="admin-actions-cell">

                                <div class="admin-actions">

                                    <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                       class="admin-action-btn action-view"
       title="View Booking" aria-label="View Booking">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
                                        View
                                    </a>

                                    @if(in_array($booking->status, ['confirmed', 'waiting']))

                                        <form method="POST"
                                              class="cancel-booking-form"
                                              action="{{ route('admin.bookings.cancel', $booking->id) }}">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="admin-action-btn action-reject"
       title="Cancel Booking" aria-label="Cancel Booking">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <path d="m6 6 12 12M18 6 6 18"/>
    </svg>
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">No bookings found.</td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <x-pagination.admin :paginator="$bookings" />

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/bookings.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin/bookings.js') }}" defer></script>
@endpush
