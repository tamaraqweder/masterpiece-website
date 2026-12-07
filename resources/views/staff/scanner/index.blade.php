@extends('layouts.staff')

@section('title', 'QR Scanner')

@section('content')

<div class="page-heading">

    <div>
        <span class="eyebrow">STAFF PORTAL</span>

        <h1>QR Scanner</h1>

        <p>Scan visitor tickets and verify bookings.</p>
    </div>

</div>


<div class="table-card">

    <h2>Verify Booking</h2>

    <form method="POST"
          action="{{ route('staff.scanner.verify') }}">

        @csrf

        <label for="code">QR Code or Booking Number</label>

        <input type="text"
               id="code"
               name="code"
               value="{{ old('code') }}"
               placeholder="Enter booking number"
               required>

        <button type="submit">
            Verify Booking
        </button>

        @error('code')

            <p style="color: #b04a37;">
                {{ $message }}
            </p>

        @enderror

    </form>

</div>


@if(isset($booking))

    <div class="table-card" style="margin-top: 18px;">

        <h2>Booking Details</h2>

        <table>

            <tr>
                <th>Booking Number</th>
                <td>{{ $booking->booking_number }}</td>
            </tr>

            <tr>
                <th>Visitor Name</th>
                <td>{{ $booking->user?->name ?? 'Unavailable' }}</td>
            </tr>

            <tr>
                <th>Visitors</th>
                <td>{{ $booking->visitor_count }}</td>
            </tr>

            <tr>
                <th>Visit Date</th>

                <td>
                    {{ $booking->timeSlot?->start_at ?? 'Unavailable' }}
                </td>
            </tr>

            <tr>
                <th>Total Price</th>
                <td>{{ $booking->total_price }} JOD</td>
            </tr>

            <tr>
                <th>Status</th>

                <td>
                    <span class="status {{ $booking->status }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </td>
            </tr>

        </table>

    </div>

@endif

@endsection