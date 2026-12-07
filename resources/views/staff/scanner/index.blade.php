@extends('layouts.staff')

@section('title', 'QR Scanner')

@push('styles')
<link rel="stylesheet"
      href="{{ asset('css/staff/scanner.css') }}">
@endpush

@section('content')

<div class="page-heading">

    <div>
        <span class="eyebrow">STAFF PORTAL</span>
        <h1>QR Scanner</h1>
        <p>Scan visitor tickets and manage check-ins.</p>
    </div>

    <div class="date-badge">
        {{ now()->format('l, d M Y') }}
    </div>

</div>


{{-- Messages --}}

@if(session('success'))

    <div class="scanner-alert success" role="status">
        {{ session('success') }}
    </div>

@endif

@if($errors->any())

    <div class="scanner-alert error" role="alert">

        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach

    </div>

@endif


<div class="scanner-grid">

    {{-- Camera --}}

    <section class="scanner-card">

        <div class="scanner-heading">

            <span class="scanner-label">CAMERA SCANNER</span>

            <h2>Scan QR Code</h2>

            <p>Position the visitor's QR code in front of the camera.</p>

        </div>

        <div class="camera-area">

            <div id="qr-reader"></div>

        </div>

        <div class="scanner-actions">

            <button type="button"
                    id="start-camera"
                    class="scanner-btn primary">
                Open Camera
            </button>

            <button type="button"
                    id="stop-camera"
                    class="scanner-btn secondary"
                    disabled>
                Stop Camera
            </button>

        </div>

        <p id="camera-message" role="status"></p>

    </section>


    {{-- Manual Verification --}}

    <section class="scanner-card">

        <div class="scanner-heading">

            <span class="scanner-label">MANUAL SEARCH</span>

            <h2>Verify Booking</h2>

            <p>Search for a booking using its unique booking number.</p>

        </div>

        <form method="POST"
              id="verify-form"
              class="verify-form"
              action="{{ route('staff.scanner.verify') }}">

            @csrf

            <label for="code">
                QR Code or Booking Number
            </label>

            <input type="text"
                   id="code"
                   name="code"
                   value="{{ old('code') }}"
                   placeholder="Enter booking number"
                   autocomplete="off"
                   required>

            <button type="submit"
                    class="scanner-btn primary">
                Verify Booking
            </button>

        </form>

        <div class="scanner-guide">

            <h3>How it works</h3>

            <div class="guide-step">
                <span>1</span>
                Scan a QR code or enter a booking number.
            </div>

            <div class="guide-step">
                <span>2</span>
                Review the visitor's booking details.
            </div>

            <div class="guide-step">
                <span>3</span>
                Confirm the visitor's check-in.
            </div>

        </div>

    </section>

</div>


{{-- Booking Details --}}

@if(isset($booking))

    <section class="scanner-card booking-result">

        <div class="result-heading">

            <div class="scanner-heading">

                <span class="scanner-label">
                    VERIFICATION RESULT
                </span>

                <h2>Booking Details</h2>

                <p>Review the booking before confirming arrival.</p>

            </div>

            <span class="status {{ $booking->status }}">
                {{ ucfirst($booking->status) }}
            </span>

        </div>


        <div class="booking-details-grid">

            <div class="booking-detail booking-reference">

                <span>Booking Number</span>

                <strong>{{ $booking->booking_number }}</strong>

            </div>

            <div class="booking-detail">

                <span>Visitor Name</span>

                <strong>
                    {{ $booking->user?->name ?? 'Unavailable' }}
                </strong>

            </div>

            <div class="booking-detail">

                <span>Visitors</span>

                <strong>{{ $booking->visitor_count }}</strong>

            </div>

            <div class="booking-detail">

                <span>Visit Date</span>

                <strong>
                    {{ $booking->timeSlot?->start_at ?? 'Unavailable' }}
                </strong>

            </div>

            <div class="booking-detail">

                <span>Total Price</span>

                <strong>{{ $booking->total_price }} JOD</strong>

            </div>

            <div class="booking-detail">

                <span>Check-in Time</span>

                <strong>
                    {{ $booking->check_in_time ?? 'Not checked in' }}
                </strong>

            </div>

        </div>


        <div class="result-footer">

            @if($booking->status === 'confirmed')

                <form method="POST"
                      action="{{ route('staff.scanner.checkIn', $booking->id) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="scanner-btn primary">

                        Confirm Check In

                    </button>

                </form>

            @else

                <p class="booking-notice">
                    This booking is not eligible for check-in.
                </p>

            @endif

        </div>

    </section>

@else

    <div class="scanner-empty">

        <h3>No booking selected</h3>

        <p>Scan a QR code or search for a booking to view its details.</p>

    </div>

@endif

@endsection


@push('scripts')

<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script src="{{ asset('js/staff/scanner.js') }}"></script>

@endpush