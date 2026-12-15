
@extends('layouts.staff')

@section('title', __('staff.qr_scanner'))

@push('styles')
<link rel="stylesheet" href="{{ asset('css/staff/scanner.css') }}">
@endpush

@section('content')

<div class="page-heading">
    <div>
        <span class="eyebrow">{{ __('staff.portal') }}</span>
        <h1>{{ __('staff.qr_scanner') }}</h1>
        <p>{{ __('staff.scan_tickets') }}</p>
    </div>

    <div class="date-badge">
        {{ now()->format('l, d M Y') }}
    </div>
</div>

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

<div class="scanner-grid">

    {{-- Camera --}}

    <section class="scanner-card">
        <div class="scanner-heading">
            <span class="scanner-label">{{ __('staff.camera_scanner') }}</span>
            <h2>{{ __('staff.scan_qr_code') }}</h2>
            <p>{{ __('staff.position_qr') }}</p>
        </div>

        <div class="camera-area">
            <div id="qr-reader"></div>
        </div>

        <div class="scanner-actions">
            <button type="button" id="start-camera" class="scanner-btn primary">
                {{ __('staff.open_camera') }}
            </button>

            <button type="button"
                    id="stop-camera"
                    class="scanner-btn secondary"
                    disabled>
                {{ __('staff.stop_camera') }}
            </button>
        </div>

        <p id="camera-message" role="status"></p>
    </section>

    {{-- Manual Verification --}}

    <section class="scanner-card">
        <div class="scanner-heading">
            <span class="scanner-label">{{ __('staff.manual_search') }}</span>
            <h2>{{ __('staff.verify_booking') }}</h2>
            <p>{{ __('staff.search_booking_number') }}</p>
        </div>

        <form method="POST"
              id="verify-form"
              class="verify-form"
              action="{{ route('staff.scanner.verify') }}">

            @csrf

            <label for="code">
                {{ __('staff.qr_or_booking_number') }}
            </label>

            <input type="text"
                   id="code"
                   name="code"
                   value="{{ old('code') }}"
                   placeholder="{{ __('staff.enter_booking_number') }}"
                   autocomplete="off"
                   required>

            <button type="submit" class="scanner-btn primary">
                {{ __('staff.verify_booking') }}
            </button>
        </form>

        <div class="scanner-guide">
            <h3>{{ __('staff.how_it_works') }}</h3>

            <div class="guide-step">
                <span>1</span>
                {{ __('staff.scan_or_enter') }}
            </div>

            <div class="guide-step">
                <span>2</span>
                {{ __('staff.review_booking') }}
            </div>

            <div class="guide-step">
                <span>3</span>
                {{ __('staff.confirm_checkin') }}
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
                    {{ __('staff.verification_result') }}
                </span>

                <h2>{{ __('staff.booking_details') }}</h2>
                <p>{{ __('staff.review_before_arrival') }}</p>
            </div>

            <span class="status {{ $booking->status }}">
                {{ __('staff.' . $booking->status) }}
            </span>
        </div>

        <div class="booking-details-grid">

            <div class="booking-detail booking-reference">
                <span>{{ __('staff.booking_number') }}</span>
                <strong>{{ $booking->booking_number }}</strong>
            </div>

            <div class="booking-detail">
                <span>{{ __('staff.visitor_name') }}</span>
                <strong>{{ $booking->user?->name ?? __('staff.unavailable') }}</strong>
            </div>

            <div class="booking-detail">
                <span>{{ __('staff.visitors') }}</span>
                <strong>{{ $booking->visitor_count }}</strong>
            </div>

            <div class="booking-detail">
                <span>{{ __('staff.visit_date') }}</span>
                <strong>{{ $booking->timeSlot?->start_at ?? __('staff.unavailable') }}</strong>
            </div>

            <div class="booking-detail">
                <span>{{ __('staff.total_price') }}</span>
                <strong>{{ $booking->total_price }} JOD</strong>
            </div>

            <div class="booking-detail">
                <span>{{ __('staff.check_in_time') }}</span>
                <strong>
                    {{ $booking->check_in_time ?? __('staff.not_checked_in') }}
                </strong>
            </div>
        </div>

        <div class="result-footer">
            @if($booking->status === 'confirmed')

                <form method="POST"
                      action="{{ route('staff.scanner.checkIn', $booking->id) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="scanner-btn primary">
                        {{ __('staff.confirm_check_in') }}
                    </button>
                </form>

            @else

                <p class="booking-notice">
                    {{ __('staff.not_eligible_checkin') }}
                </p>

            @endif
        </div>
    </section>

@else

    <div class="scanner-empty">
        <h3>{{ __('staff.no_booking_selected') }}</h3>
        <p>{{ __('staff.scan_or_search') }}</p>
    </div>

@endif

@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="{{ asset('js/staff/scanner.js') }}"></script>
@endpush
