@extends('layouts.staff')

@section('title', 'Queue Management')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/staff/queue.css') }}">
@endpush

@section('content')

{{-- Page Heading --}}

<div class="page-heading">

    <div>
        <span class="eyebrow">STAFF PORTAL</span>
        <h1>Queue Management</h1>
        <p>Monitor visitor arrivals, entry and completed visits.</p>
    </div>

    <div class="date-badge">
        {{ now()->format('l, d M Y') }}
    </div>

</div>


{{-- Messages --}}

@if(session('success'))
    <div data-cmj-popup="success" hidden>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div data-cmj-popup="error" hidden>
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif


{{-- Statistics --}}

<div class="stats-grid">

    <div class="stat-card yellow">
        <p>Waiting Bookings</p>
        <h2>{{ $waitingCount }}</h2>
    </div>

    <div class="stat-card yellow">
        <p>Waiting Visitors</p>
        <h2>{{ $waitingVisitors }}</h2>
    </div>

    <div class="stat-card sky">
        <p>Inside Bookings</p>
        <h2>{{ $insideCount }}</h2>
    </div>

    <div class="stat-card sky">
        <p>Inside Visitors</p>
        <h2>{{ $insideVisitors }}</h2>
    </div>

</div>


{{-- Search & Filters --}}

<div class="table-card queue-filters">

    <div class="section-heading">
        <h2>Search & Filters</h2>
        <p>Find and filter visitor bookings.</p>
    </div>

    <form method="GET"
          action="{{ route('staff.queue.index') }}"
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

                <option value="waiting"
                    @selected($status === 'waiting')>
                    Waiting
                </option>

                <option value="inside"
                    @selected($status === 'inside')>
                    Inside
                </option>

            </select>

        </div>

        <div class="filter-group">

            <label for="sort">Sort By</label>

            <select name="sort" id="sort">

                <option value="asc"
                    @selected($sort === 'asc')>
                    Oldest First
                </option>

                <option value="desc"
                    @selected($sort === 'desc')>
                    Newest First
                </option>

            </select>

        </div>

        <div class="filter-actions">

            <button type="submit"
                    class="queue-btn primary">

                Apply Filters

            </button>

            <a href="{{ route('staff.queue.index') }}"
               class="queue-btn secondary">

                Reset

            </a>

        </div>

    </form>

</div>


{{-- Waiting Queue --}}

@if($status === 'all' || $status === 'waiting')

<div class="table-card queue-table">

    <div class="queue-table-heading">

        <div>
            <h2>Waiting Queue</h2>
            <p>Visitors waiting to enter the museum.</p>
        </div>

        <span class="queue-count waiting">
            {{ $waitingBookings->total() }} Bookings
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
                    <th>Check-in Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($waitingBookings as $booking)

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

                        <td class="queue-date">
                            {{ $booking->check_in_time }}
                        </td>

                        <td>

                            <span class="status waiting">
                                Waiting
                            </span>

                        </td>

                        <td>

                            <form method="POST"
                                  action="{{ route('staff.queue.allowEntry', $booking->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="queue-btn entry">

                                    Allow Entry

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-state">
                            No waiting bookings found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-container">

        {{ $waitingBookings->links('components.pagination.visitor') }}

    </div>

</div>

@endif


{{-- Inside Visitors --}}

@if($status === 'all' || $status === 'inside')

<div class="table-card queue-table">

    <div class="queue-table-heading">

        <div>
            <h2>Inside Visitors</h2>
            <p>Visitors currently inside the museum.</p>
        </div>

        <span class="queue-count inside">
            {{ $insideBookings->total() }} Bookings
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
                    <th>Entry Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($insideBookings as $booking)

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

                        <td class="queue-date">
                            {{ $booking->entry_time }}
                        </td>

                        <td>

                            <span class="status inside">
                                Inside
                            </span>

                        </td>

                        <td>

                            <form method="POST"
                                  action="{{ route('staff.queue.completeVisit', $booking->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="queue-btn complete">

                                    Complete Visit

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="empty-state">
                            No inside bookings found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-container">

        {{ $insideBookings->links('components.pagination.visitor') }}

    </div>

</div>

@endif

@endsection