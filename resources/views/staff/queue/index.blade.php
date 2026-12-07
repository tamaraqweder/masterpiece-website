@extends('layouts.staff')

@section('title', 'Queue Management')

@section('content')

<div class="page-heading">

    <div>
        <span class="eyebrow">STAFF PORTAL</span>
        <h1>Queue Management</h1>
        <p>Manage waiting and inside visitors.</p>
    </div>

</div>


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


<div class="table-card">

    <h2>Waiting Queue</h2>

    @forelse($waitingBookings as $booking)

        <p>
            {{ $booking->booking_number }} |
            {{ $booking->user?->name ?? 'Unavailable' }} |
            {{ $booking->visitor_count }} Visitors |
            {{ $booking->check_in_time }}
        </p>

    @empty

        <p>No waiting bookings.</p>

    @endforelse

    {{ $waitingBookings->withQueryString()->links('components.pagination.visitor') }}

</div>


<div class="table-card" style="margin-top: 15px;">

    <h2>Inside Visitors</h2>

    @forelse($insideBookings as $booking)

        <p>
            {{ $booking->booking_number }} |
            {{ $booking->user?->name ?? 'Unavailable' }} |
            {{ $booking->visitor_count }} Visitors |
            {{ $booking->entry_time }}
        </p>

    @empty

        <p>No visitors inside.</p>

    @endforelse

    {{ $insideBookings->withQueryString()->links('components.pagination.visitor') }}

</div>

@endsection