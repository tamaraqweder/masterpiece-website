@extends('layouts.staff')

@section('title', 'Dashboard')

@section('content')

<div class="page-heading">

    <div>

        <span class="eyebrow">STAFF PORTAL</span>

        <h1>Dashboard</h1>

        <p>Monitor today's bookings and visitor activity.</p>

    </div>

    <div class="date-badge">
        {{ now()->format('l, d M Y') }}
    </div>

</div>


{{-- Statistics --}}

<div class="stats-grid">

    <div class="stat-card sky">
        <p>Today's Bookings</p>
        <h2>{{ $totalBookings }}</h2>
    </div>

    <div class="stat-card yellow">
        <p>Expected Visitors</p>
        <h2>{{ $expectedVisitors }}</h2>
    </div>

    <div class="stat-card sky">
        <p>Confirmed Bookings</p>
        <h2>{{ $confirmedBookings }}</h2>
    </div>

    <div class="stat-card yellow">
        <p>Waiting Visitors</p>
        <h2>{{ $waitingVisitors }}</h2>
    </div>

    <div class="stat-card sky">
        <p>Visitors Inside</p>
        <h2>{{ $insideVisitors }}</h2>
    </div>

    <div class="stat-card cream">
        <p>Completed Bookings</p>
        <h2>{{ $completedBookings }}</h2>
    </div>

    <div class="stat-card coral">
        <p>Cancelled Bookings</p>
        <h2>{{ $cancelledBookings }}</h2>
    </div>

    <div class="stat-card cream">
        <p>Absent Bookings</p>
        <h2>{{ $absentBookings }}</h2>
    </div>

</div>


{{-- Today's Bookings --}}

<div class="table-card">

    <div class="section-heading">

        <h2>Today's Bookings</h2>

        <p>View today's scheduled museum visits.</p>

    </div>

    <div class="table-responsive">

        <table>

            <thead>

                <tr>
                    <th>Booking Number</th>
                    <th>Visitor Name</th>
                    <th>Time Slot</th>
                    <th>Visitors</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                @forelse($bookings as $booking)

                    <tr>

                        <td>{{ $booking->booking_number }}</td>

                        <td>
                            {{ $booking->user?->name ?? 'Unavailable' }}
                        </td>

                        <td>

                            @if($booking->timeSlot)

                                {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('h:i A') }}

                                -

                                {{ \Carbon\Carbon::parse($booking->timeSlot->end_at)->format('h:i A') }}

                            @else

                                Unavailable

                            @endif

                        </td>

                        <td>{{ $booking->visitor_count }}</td>

                        <td>

                            <span class="status {{ $booking->status }}">

                                {{ ucfirst($booking->status) }}

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="empty-state">

                            No bookings scheduled for today.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-container">

        {{ $bookings->links('components.pagination.visitor') }}

    </div>

</div>

@endsection