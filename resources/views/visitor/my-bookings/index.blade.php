
@extends('layouts.visitor')

@section('title', 'My Bookings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/my-bookings.css') }}">
@endpush

@section('content')

@php
    $statusTranslations = [
        'all' => 'الكل',
        'pending' => 'قيد الانتظار',
        'confirmed' => 'مؤكد',
        'waiting' => 'في قائمة الانتظار',
        'inside' => 'داخل المتحف',
        'completed' => 'مكتمل',
        'cancelled' => 'ملغى',
        'absent' => 'لم يحضر',
    ];
@endphp

<div class="booking-container visitor-page my-bookings-page">

    <h1 data-en="My Bookings"
        data-ar="حجوزاتي">
        My Bookings
    </h1>

    <p data-en="Manage and track your museum visits."
       data-ar="إدارة ومتابعة زياراتك للمتحف.">
        Manage and track your museum visits.
    </p>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    <div class="tickets-grid metric-grid">

        <div class="ticket-card">

            <h3 data-en="Total Bookings"
                data-ar="إجمالي الحجوزات">
                Total Bookings
            </h3>

            <strong>{{ $totalBookings }}</strong>

        </div>

        <div class="ticket-card">

            <h3 data-en="Pending"
                data-ar="قيد الانتظار">
                Pending
            </h3>

            <strong>{{ $pendingBookings }}</strong>

        </div>

        <div class="ticket-card">

            <h3 data-en="Confirmed"
                data-ar="الحجوزات المؤكدة">
                Confirmed
            </h3>

            <strong>{{ $confirmedBookings }}</strong>

        </div>

        <div class="ticket-card">

            <h3 data-en="Completed"
                data-ar="الحجوزات المكتملة">
                Completed
            </h3>

            <strong>{{ $completedBookings }}</strong>

        </div>

        <div class="ticket-card">

            <h3 data-en="Cancelled"
                data-ar="الحجوزات الملغاة">
                Cancelled
            </h3>

            <strong>{{ $cancelledBookings }}</strong>

        </div>

    </div>

    <!-- Status Filter -->

    <form method="GET"
          action="{{ route('visitor.my-bookings.index') }}">

        <label for="status"
               data-en="Filter by Status"
               data-ar="التصفية حسب الحالة">
            Filter by Status
        </label>

        <select name="status"
                id="status"
                onchange="this.form.submit()">

            @foreach($statusTranslations as $item => $translation)

                <option value="{{ $item }}"
                        data-en="{{ ucfirst($item) }}"
                        data-ar="{{ $translation }}"
                        @selected($status === $item)>

                    {{ ucfirst($item) }}

                </option>

            @endforeach

        </select>

    </form>

    <!-- Bookings -->

    @forelse($bookings as $booking)

        <div class="booking-details">

            <h3 dir="ltr"
                style="text-align: start; overflow-wrap: anywhere;">
                {{ $booking->booking_number }}
            </h3>

            <!-- Booking Status -->

            <p>

                <strong data-en="Status:"
                        data-ar="الحالة:">
                    Status:
                </strong>

                <span data-en="{{ ucfirst($booking->status) }}"
                      data-ar="{{ $statusTranslations[$booking->status] ?? $booking->status }}">

                    {{ ucfirst($booking->status) }}

                </span>

            </p>

            <!-- Visit Date -->

            <p>

                <strong data-en="Visit Date:"
                        data-ar="تاريخ الزيارة:">
                    Visit Date:
                </strong>

                @if($booking->timeSlot)

                    @php
                        $visitDate = \Carbon\Carbon::parse(
                            $booking->timeSlot->start_at
                        );
                    @endphp

                    <span data-en="{{ $visitDate->format('d M Y') }}"
                          data-ar="{{ $visitDate->copy()->locale('ar')->translatedFormat('d F Y') }}">

                        {{ $visitDate->format('d M Y') }}

                    </span>

                @else

                    <span data-en="Unavailable"
                          data-ar="غير متاح">
                        Unavailable
                    </span>

                @endif

            </p>

            <!-- Visitors -->

            <p>

                <strong data-en="Visitors:"
                        data-ar="عدد الزوار:">
                    Visitors:
                </strong>

                {{ $booking->visitor_count }}

            </p>

            <!-- Total Price -->

            <p>

                <strong data-en="Total:"
                        data-ar="المبلغ الإجمالي:">
                    Total:
                </strong>

                {{ number_format($booking->total_price, 3) }}

                <span data-en="JOD"
                      data-ar="د.أ">
                    JOD
                </span>

            </p>

            <!-- View Details -->

            <a href="{{ route('visitor.my-bookings.show', $booking->id) }}"
               class="booking-back"
               data-en="View Details"
               data-ar="عرض التفاصيل">

                View Details

            </a>

            <!-- Continue Payment -->

            @if($booking->status === 'pending'
                && $booking->payment_expires_at
                && $booking->payment_expires_at->gte(now()->addMinutes(31)))

                <a href="{{ route('visitor.booking.checkout', $booking->id) }}"
                   class="booking-btn"
                   data-en="Continue Payment"
                   data-ar="متابعة الدفع">

                    Continue Payment

                </a>

            @endif

            <!-- Cancel Booking -->

            @if($booking->status === 'pending' && $booking->payments->isEmpty())

                <form method="POST"
                      action="{{ route('visitor.my-bookings.cancel', $booking->id) }}"
                      data-confirm-en="Are you sure you want to cancel this booking?"
                      data-confirm-ar="هل أنت متأكد من رغبتك في إلغاء هذا الحجز؟">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn danger"
                            data-en="Cancel Booking"
                            data-ar="إلغاء الحجز">

                        Cancel Booking

                    </button>

                </form>

            @endif

        </div>

    @empty

        <div class="booking-details">

            <p data-en="No bookings found."
               data-ar="لا توجد حجوزات.">

                No bookings found.

            </p>

            <a href="{{ route('visitor.booking.index') }}"
               class="booking-btn"
               data-en="Book a Visit"
               data-ar="احجز زيارة">

                Book a Visit

            </a>

        </div>

    @endforelse

    <!-- Pagination -->

    <div class="pagination-container">

        {{ $bookings->links('components.pagination.visitor') }}

    </div>

</div>

@endsection
