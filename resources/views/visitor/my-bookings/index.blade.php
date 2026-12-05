@extends('layouts.visitor')

@section('title', 'My Bookings')

@section('content')

<div class="booking-container">

    <h1>My Bookings</h1>

    <p>Manage and track your museum visits.</p>

    @if(session('success'))

        <div class="success-message">
            {{ session('success') }}
        </div>

    @endif


    {{-- Booking Statistics --}}

    <div class="tickets-grid">

        <div class="ticket-card">
            <h3>Total Bookings</h3>
            <strong>{{ $totalBookings }}</strong>
        </div>

        <div class="ticket-card">
            <h3>Pending</h3>
            <strong>{{ $pendingBookings }}</strong>
        </div>

        <div class="ticket-card">
            <h3>Confirmed</h3>
            <strong>{{ $confirmedBookings }}</strong>
        </div>

        <div class="ticket-card">
            <h3>Completed</h3>
            <strong>{{ $completedBookings }}</strong>
        </div>

        <div class="ticket-card">
            <h3>Cancelled</h3>
            <strong>{{ $cancelledBookings }}</strong>
        </div>

    </div>


    {{-- Status Filter --}}

    <form method="GET"
          action="{{ route('visitor.my-bookings.index') }}">

        <label for="status">Filter by Status</label>

        <select name="status" id="status"
                onchange="this.form.submit()">

            @foreach([
                'all',
                'pending',
                'confirmed',
                'waiting',
                'inside',
                'completed',
                'cancelled',
                'absent'
            ] as $item)

                <option value="{{ $item }}"
                        @selected($status === $item)>

                    {{ ucfirst($item) }}

                </option>

            @endforeach

        </select>

    </form>


    {{-- Bookings List --}}

    @forelse($bookings as $booking)

        <div class="booking-details">

            <h3>{{ $booking->booking_number }}</h3>

            <p>
                <strong>Status:</strong>
                {{ ucfirst($booking->status) }}
            </p>

            <p>
                <strong>Visit Date:</strong>

                @if($booking->timeSlot)

                    {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('d M Y') }}

                @else

                    Unavailable

                @endif
            </p>

            <p>
                <strong>Visitors:</strong>
                {{ $booking->visitor_count }}
            </p>

            <p>
                <strong>Total:</strong>
                {{ number_format($booking->total_price, 3) }} JOD
            </p>


            {{-- View Details --}}

            <a href="{{ route('visitor.my-bookings.show', $booking->id) }}"
               class="booking-back">

                View Details

            </a>


            {{-- Continue Payment --}}

            @if($booking->status === 'pending'
                && $booking->payment_expires_at
                && $booking->payment_expires_at->gte(now()->addMinutes(31)))

                <a href="{{ route('visitor.booking.checkout', $booking->id) }}"
                   class="booking-back">

                    Continue Payment

                </a>

            @endif


            {{-- Cancel Booking --}}

            @if($booking->status === 'pending'
                && $booking->payments->isEmpty())

                <form method="POST"
                      action="{{ route('visitor.my-bookings.cancel', $booking->id) }}"
                      onsubmit="return confirm('Are you sure you want to cancel this booking?')">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="booking-btn">
                        Cancel Booking
                    </button>

                </form>

            @endif

        </div>

    @empty

        <div class="booking-details">

            <p>No bookings found.</p>

            <a href="{{ route('visitor.booking.index') }}"
               class="booking-back">

                Book a Visit

            </a>

        </div>

    @endforelse


    {{-- Pagination --}}

    <div class="pagination-container">

        {{ $bookings->links() }}

    </div>

</div>

@endsection