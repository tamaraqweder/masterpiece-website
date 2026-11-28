
@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')

@section('content')

@php
    $periodOptions = [
        'today' => 'Today',
        '7' => 'Last 7 Days',
        '14' => 'Last 14 Days',
        '30' => 'Last 30 Days',
        'month' => 'This Month',
        'all' => 'All Time',
    ];

    $statuses = [
        'confirmed',
        'waiting',
        'inside',
        'completed',
        'cancelled',
        'absent'
    ];

    $maxRevenue = max(1, max($revenueValues ?: [0]));

    $maxBookings = max(1, $bookingStatuses->max() ?? 0);

    $cards = [
        ['Registered Visitors', $totalVisitors, 'users', '#2B9668', '#E0F2E9'],
        ['Total Bookings', $totalBookings, 'calendar', '#F04432', '#FFEBE7'],
        ['Total Revenue', number_format($totalRevenue, 3) . ' JOD', 'credit-card', '#986F00', '#FFF4CE'],
        ['Waiting Visitors', $waitingVisitors, 'clock', '#2B9668', '#E0F2E9'],
        ['Staff Requests', $pendingStaff, 'user', '#F04432', '#FFEBE7'],
        ['Pending Reviews', $pendingReviews, 'star', '#986F00', '#FFF4CE'],
    ];
@endphp

<div class="nx-admin-dashboard">

    {{-- Page Header --}}

    <div class="nx-page-header">
        <div>
            <h1>Welcome to Children's Museum Jordan!</h1>
            <p>Manage visits, monitor bookings, and create joyful experiences.</p>
        </div>
    </div>


    {{-- Date Filter --}}

    <form method="GET"
          action="{{ route('admin.dashboard') }}"
          class="museum-dashboard-filter">

        <input type="hidden" name="search" value="{{ $search }}">
        <input type="hidden" name="status" value="{{ $status }}">
        <input type="hidden" name="sort" value="{{ $sort }}">

        <label for="period">Date Range</label>

        <select name="period" id="period">

            @foreach ($periodOptions as $value => $label)

                <option value="{{ $value }}"
                    @selected((string) $value === (string) $period)>

                    {{ $label }}

                </option>

            @endforeach

        </select>

        <button type="submit" class="museum-filter-apply">
            Apply
        </button>

    </form>


    {{-- Statistics Cards --}}

    <div class="museum-kpi-grid">

        @foreach ($cards as [$label, $value, $icon, $color, $background])

            <div class="museum-kpi-card">

                <div class="museum-kpi-icon"
                     style="color: {{ $color }};
                            background: {{ $background }};">

                    @include('layouts.dashboard.partials.icon', [
                        'name' => $icon,
                        'size' => 24
                    ])

                </div>

                <div class="museum-kpi-info">

                    <div class="museum-kpi-label">
                        {{ $label }}
                    </div>

                    <div class="museum-kpi-value">
                        {{ $value }}
                    </div>

                </div>

            </div>

        @endforeach

    </div>


    {{-- Charts --}}

    <div class="museum-charts-grid">


        {{-- Revenue Overview --}}

        <div class="museum-panel">

            <div class="museum-panel-header">

                <h2>Revenue Overview</h2>

                <p>
                    Daily paid revenue ·
                    {{ $periodOptions[$period] }}
                </p>

            </div>

            <div class="museum-css-chart">

                @forelse ($revenueLabels as $index => $label)

                    @php
                        $revenue = $revenueValues[$index] ?? 0;

                        $height = ($revenue / $maxRevenue) * 100;
                    @endphp

                    <div class="museum-bar-column">

                        <div class="museum-bar-area">

                            <div class="museum-chart-bar"
                                 style="height: {{ $height }}%;"
                                 title="{{ $label }}: {{ number_format($revenue, 3) }} JOD">

                                @if ($revenue > 0)

                                    <span class="museum-bar-value">
                                        {{ number_format($revenue, 2) }}
                                    </span>

                                @endif

                            </div>

                        </div>

                        <span class="museum-bar-label">
                            {{ $label }}
                        </span>

                    </div>

                @empty

                    <p class="museum-chart-no-data">
                        No revenue available.
                    </p>

                @endforelse

            </div>

        </div>


        {{-- Completion Rate --}}

        <div class="museum-panel">

            <div class="museum-panel-header">

                <h2>Completion Rate</h2>

                <p>Completed bookings / Total bookings</p>

            </div>

            <div class="museum-css-ring"
                 style="--completion: {{ $completionRate }}%;">

                <div class="museum-css-ring-inner">

                    <strong>
                        {{ $completionRate }}%
                    </strong>

                    <span>
                        {{ $completedBookings }} of
                        {{ $totalBookings }} bookings
                    </span>

                </div>

            </div>

        </div>


        {{-- Bookings Overview --}}

        <div class="museum-panel">

            <div class="museum-panel-header">

                <h2>Bookings Overview</h2>

                <p>Number of bookings by status</p>

            </div>

            <div class="museum-css-chart">

                @foreach ($statuses as $bookingStatus)

                    @php
                        $count = $bookingStatuses[$bookingStatus] ?? 0;

                        $height = ($count / $maxBookings) * 100;
                    @endphp

                    <div class="museum-bar-column">

                        <div class="museum-bar-area">

                            <div class="museum-chart-bar"
                                 style="height: {{ $height }}%;"
                                 title="{{ ucfirst($bookingStatus) }}: {{ $count }}">

                                <span class="museum-bar-value">
                                    {{ $count }}
                                </span>

                            </div>

                        </div>

                        <span class="museum-bar-label">
                            {{ ucfirst($bookingStatus) }}
                        </span>

                    </div>

                @endforeach

            </div>

        </div>


        {{-- Booking Distribution --}}

        <div class="museum-panel">

            <div class="museum-panel-header">

                <h2>Booking Distribution</h2>

                <p>Share of bookings in selected period</p>

            </div>

            @foreach ($statuses as $distributionStatus)

                @php
                    $count = $bookingStatuses[$distributionStatus] ?? 0;

                    $percent = $totalBookings > 0
                        ? round(($count / $totalBookings) * 100, 1)
                        : 0;
                @endphp

                <div class="museum-progress-row">

                    <div class="museum-progress-label">

                        <span>
                            {{ ucfirst($distributionStatus) }}
                        </span>

                        <strong>
                            {{ $count }} · {{ $percent }}%
                        </strong>

                    </div>

                    <div class="museum-progress-track"
                         role="progressbar"
                         aria-label="{{ ucfirst($distributionStatus) }}"
                         aria-valuenow="{{ $percent }}"
                         aria-valuemin="0"
                         aria-valuemax="100">

                        <div style="width: {{ $percent }}%"></div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>


    {{-- Recent Bookings --}}

    <div class="museum-panel museum-bookings-panel"
         id="recent-bookings">

        <div class="museum-panel-header museum-bookings-heading">

            <div>

                <h2>Recent Bookings</h2>

                <p>Reservations in selected period</p>

            </div>

            <span class="museum-result-count">
                {{ $recentBookings->total() }} bookings
            </span>

        </div>


        {{-- Search, Filter and Sort --}}

        <form method="GET"
              action="{{ route('admin.dashboard') }}#recent-bookings"
              class="museum-bookings-filter">

            <input type="hidden"
                   name="period"
                   value="{{ $period }}">


            {{-- Search --}}

            <div class="museum-filter-field museum-search-field">

                <label for="booking-search">Search</label>

                <input type="search"
                       id="booking-search"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Visitor name or booking number">

            </div>


            {{-- Status Filter --}}

            <div class="museum-filter-field">

                <label for="booking-status">Status</label>

                <select id="booking-status" name="status">

                    <option value="all" @selected($status === 'all')>
                        All Statuses
                    </option>

                    @foreach ($statuses as $option)

                        <option value="{{ $option }}"
                            @selected($status === $option)>

                            {{ ucfirst($option) }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Sort --}}

            <div class="museum-filter-field">

                <label for="booking-sort">Sort By</label>

                <select id="booking-sort" name="sort">

                    <option value="desc" @selected($sort === 'desc')>
                        Newest First
                    </option>

                    <option value="asc" @selected($sort === 'asc')>
                        Oldest First
                    </option>

                </select>

            </div>


            <button type="submit" class="museum-filter-apply">
                Apply
            </button>

            <a class="museum-filter-reset"
               href="{{ route('admin.dashboard', ['period' => $period]) }}#recent-bookings">

                Reset

            </a>

        </form>


        {{-- Bookings Table --}}

        <div class="museum-table-wrapper">

            <table class="museum-table">

                <thead>

                    <tr>
                        <th>Booking Number</th>
                        <th>Visitor</th>
                        <th>Guests</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Booking Date</th>
                        <th>Visit Date</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($recentBookings as $booking)

                        <tr>

                            <td class="museum-booking-id"
                                title="{{ $booking->booking_number }}">

                                {{ \Illuminate\Support\Str::limit($booking->booking_number, 13) }}

                            </td>

                            <td class="museum-visitor-name">

                                {{ $booking->user?->name ?? 'Unknown' }}

                            </td>

                            <td>
                                {{ $booking->visitor_count }}
                            </td>

                            <td>
                                {{ number_format($booking->total_price, 3) }} JOD
                            </td>

                            <td>

                                <span class="museum-status museum-status--{{ $booking->status }}">

                                    {{ ucfirst($booking->status) }}

                                </span>

                            </td>

                            <td>

                                {{ $booking->created_at?->format('d M Y') ?? 'N/A' }}

                            </td>

                            <td>

                                @if ($booking->timeSlot?->start_at)

                                    {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('d M Y') }}

                                    <small class="museum-visit-time">

                                        {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('h:i A') }}

                                    </small>

                                @else

                                    N/A

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7" class="museum-empty">

                                No bookings match your filters.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

        <div class="museum-pagination">

            <div class="museum-pagination-info">

                @if ($recentBookings->count())

                    Showing {{ $recentBookings->firstItem() }}
                    –
                    {{ $recentBookings->lastItem() }}
                    of {{ $recentBookings->total() }} bookings

                @else

                    No bookings on this page.

                @endif

            </div>

            @if ($recentBookings->hasPages())

                <nav class="museum-pagination-links"
                     aria-label="Bookings pagination">


                    {{-- Previous Page --}}

                    @if ($recentBookings->onFirstPage())

                        <span class="museum-page-disabled"
                              aria-disabled="true">
                            ‹
                        </span>

                    @else

                        <a href="{{ $recentBookings->previousPageUrl() }}#recent-bookings">
                            ‹
                        </a>

                    @endif


                    {{-- Page Numbers --}}

                    @for (
                        $page = max(1, $recentBookings->currentPage() - 2);
                        $page <= min($recentBookings->lastPage(), $recentBookings->currentPage() + 2);
                        $page++
                    )

                        @if ($page == $recentBookings->currentPage())

                            <span class="museum-page-active"
                                  aria-current="page">

                                {{ $page }}

                            </span>

                        @else

                            <a href="{{ $recentBookings->url($page) }}#recent-bookings">

                                {{ $page }}

                            </a>

                        @endif

                    @endfor


                    {{-- Next Page --}}

                    @if ($recentBookings->hasMorePages())

                        <a href="{{ $recentBookings->nextPageUrl() }}#recent-bookings">
                            ›
                        </a>

                    @else

                        <span class="museum-page-disabled"
                              aria-disabled="true">
                            ›
                        </span>

                    @endif

                </nav>

            @endif

        </div>

    </div>

</div>

@endsection


@push('styles')

<link rel="stylesheet" href="{{ asset('css/admin/dashboard-page.css') }}">

@endpush
