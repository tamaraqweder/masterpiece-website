@extends('layouts.staff')

@section('title', 'Bookings Management')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/staff/queue.css') }}">
@endpush

@section('content')

{{-- Page Heading --}}

<div class="page-heading">

    <div>
        <span class="eyebrow">STAFF PORTAL</span>
        <h1>Bookings Management</h1>
        <p>View and monitor museum visitor bookings.</p>
    </div>

    <div class="date-badge">
        {{ now()->format('l, d M Y') }}
    </div>

</div>


{{-- Error Messages --}}

@if($errors->any())

    <div class="queue-alert error">

        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach

    </div>

@endif


{{-- Statistics --}}

<div class="stats-grid">

    <div class="stat-card cream">
        <p>Total Bookings</p>
        <h2>{{ $totalBookings }}</h2>
    </div>

    <div class="stat-card sky">
        <p>Confirmed Bookings</p>
        <h2>{{ $confirmedCount }}</h2>
    </div>

    <div class="stat-card yellow">
        <p>Completed Bookings</p>
        <h2>{{ $completedCount }}</h2>
    </div>

    <div class="stat-card coral">
        <p>Cancelled Bookings</p>
        <h2>{{ $cancelledCount }}</h2>
    </div>

</div>


{{-- Search & Filters --}}

<div class="table-card queue-filters">

    <div class="section-heading">
        <h2>Search & Filters</h2>
        <p>Find bookings using the filters below.</p>
    </div>

    <form method="GET"
          action="{{ route('staff.bookings.index') }}"
          class="filter-form">

        <div class="filter-group">

            <label for="search">Search Booking</label>

            <input type="text"
                   id="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Visitor name or booking number">

        </div>

        <div class="filter-group">

            <label for="date">Visit Date</label>

            <input type="date"
                   id="date"
                   name="date"
                   value="{{ $date }}">

        </div>

        <div class="filter-group">

            <label for="status">Status</label>

            <select name="status" id="status">

                <option value="all"
                    @selected($status === 'all')>
                    All Statuses
                </option>

                <option value="pending"
                    @selected($status === 'pending')>
                    Pending
                </option>

                <option value="confirmed"
                    @selected($status === 'confirmed')>
                    Confirmed
                </option>

                <option value="waiting"
                    @selected($status === 'waiting')>
                    Waiting
                </option>

                <option value="inside"
                    @selected($status === 'inside')>
                    Inside
                </option>

                <option value="completed"
                    @selected($status === 'completed')>
                    Completed
                </option>

                <option value="cancelled"
                    @selected($status === 'cancelled')>
                    Cancelled
                </option>

                <option value="absent"
                    @selected($status === 'absent')>
                    Absent
                </option>

            </select>

        </div>

        <div class="filter-group">

            <label for="sort">Sort By</label>

            <select name="sort" id="sort">

                <option value="desc"
                    @selected($sort === 'desc')>
                    Newest First
                </option>

                <option value="asc"
                    @selected($sort === 'asc')>
                    Oldest First
                </option>

            </select>

        </div>

        <div class="filter-actions">

            <button type="submit"
                    class="queue-btn primary">

                Apply Filters

            </button>

            <a href="{{ route('staff.bookings.index') }}"
               class="queue-btn secondary">

                Reset

            </a>

        </div>

    </form>

</div>


{{-- Bookings Table --}}

<div class="table-card queue-table">

    <div class="queue-table-heading">

        <div>
            <h2>All Bookings</h2>
            <p>View registered museum visits.</p>
        </div>

        <span class="queue-count inside">
            {{ $bookings->total() }} Bookings
        </span>

    </div>

    <div class="table-responsive">

        <table>

            <thead>

                <tr>
                    <th>Booking Number</th>
                    <th>Visitor Name</th>
                    <th>Visitors</th>
                    <th>Visit Date</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Created At</th><th>Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($bookings as $booking)

                    <tr>

                        <td>

                            <span class="booking-reference"
                                  title="{{ $booking->booking_number }}">

                                {{ $booking->booking_number }}

                            </span>

                        </td>

                        <td class="visitor-name">

                            {{ $booking->user?->name ?? 'Unavailable' }}

                        </td>

                        <td>

                            <span class="visitor-number">

                                {{ $booking->visitor_count }}

                            </span>

                        </td>

                        <td class="queue-date">

                            {{ $booking->timeSlot?->start_at ?? '-' }}

                        </td>

                        <td>

                            {{ number_format($booking->total_price, 3) }} JOD

                        </td>

                        <td>

                            <span class="status {{ $booking->status }}">

                                {{ ucfirst($booking->status) }}

                            </span>

                        </td>

                        <td class="queue-date">

                            {{ $booking->created_at?->format('d M Y, H:i') }}

                        </td>

                    <td>
    <a href="{{ route('staff.bookings.show', $booking->id) }}"
       class="queue-btn primary">
        View Details
    </a>
</td>
</tr>

@empty

                    <tr>

                        <td colspan="8" class="empty-state">

                            No bookings found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- Pagination --}}

    <div class="pagination-container">

        {{ $bookings->links('components.pagination.visitor') }}

    </div>

</div>

@endsection