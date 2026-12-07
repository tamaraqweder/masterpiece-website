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


{{-- Success Message --}}

@if(session('success'))

    <div class="table-card"
         style="margin-bottom: 15px; background: #dcefff;">

        {{ session('success') }}

    </div>

@endif


{{-- Error Messages --}}

@if($errors->any())

    <div class="table-card"
         style="margin-bottom: 15px; background: #ffe1da;">

        @foreach($errors->all() as $error)

            <p>{{ $error }}</p>

        @endforeach

    </div>

@endif


{{-- Camera Scanner --}}

<div class="table-card" style="margin-bottom: 18px;">

    <h2>Scan QR Code</h2>

    <p style="margin: 10px 0;">
        Use your camera to scan the visitor ticket.
    </p>

    <div id="qr-reader"
         style="width: 100%; max-width: 400px;">
    </div>

    <div style="margin-top: 15px;">

        <button type="button" id="start-camera">
            Open Camera
        </button>

        <button type="button" id="stop-camera" disabled>
            Stop Camera
        </button>

    </div>

    <p id="camera-message"
       style="margin-top: 10px; color: #b04a37;">
    </p>

</div>


{{-- Manual Verification --}}

<div class="table-card">

    <h2>Verify Booking</h2>

    <form method="POST"
          id="verify-form"
          action="{{ route('staff.scanner.verify') }}"
          style="margin-top: 15px;">

        @csrf

        <label for="code">
            QR Code or Booking Number
        </label>

        <input type="text"
               id="code"
               name="code"
               value="{{ old('code') }}"
               placeholder="Enter booking number"
               required>

        <button type="submit">
            Verify Booking
        </button>

    </form>

</div>


{{-- Booking Details --}}

@if(isset($booking))

    <div class="table-card" style="margin-top: 18px;">

        <h2>Booking Details</h2>

        <div class="table-responsive">

            <table>

                <tr>
                    <th>Booking Number</th>
                    <td>{{ $booking->booking_number }}</td>
                </tr>

                <tr>
                    <th>Visitor Name</th>
                    <td>
                        {{ $booking->user?->name ?? 'Unavailable' }}
                    </td>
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

                <tr>
                    <th>Check-in Time</th>
                    <td>
                        {{ $booking->check_in_time ?? 'Not checked in' }}
                    </td>
                </tr>

            </table>

        </div>


        @if($booking->status === 'confirmed')

            <form method="POST"
                  action="{{ route('staff.scanner.checkIn', $booking->id) }}"
                  style="margin-top: 20px;">

                @csrf
                @method('PATCH')

                <button type="submit"
                        style="background: #20354b;
                               color: white;
                               padding: 12px 24px;
                               border: none;
                               border-radius: 8px;
                               cursor: pointer;">

                    Check In

                </button>

            </form>

        @else

            <p style="margin-top: 15px;">
                This booking is not eligible for check-in.
            </p>

        @endif

    </div>

@endif

@endsection


@push('scripts')

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script src="{{ asset('js/staff/scanner.js') }}"></script>

@endpush