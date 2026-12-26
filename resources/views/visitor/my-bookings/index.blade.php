@extends('layouts.visitor')

@section('title', 'My Bookings')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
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

<div class="vk-page vk-bookings">

    @include('visitor.partials.hero', [
        'tone' => 'sky',
        'art' => 'ticket',
        'photo' => 'exhibits/air-flight.jpg',
        'script' => ['Your museum days', 'أيامك في المتحف'],
        'title' => ['My Bookings', 'حجوزاتي'],
        'lead' => ['Manage and track your museum visits.', 'إدارة ومتابعة زياراتك للمتحف.'],
        'stats' => [
            ['Total Bookings', 'إجمالي الحجوزات', $totalBookings],
            ['Pending', 'قيد الانتظار', $pendingBookings],
            ['Confirmed', 'الحجوزات المؤكدة', $confirmedBookings],
            ['Completed', 'الحجوزات المكتملة', $completedBookings],
            ['Cancelled', 'الحجوزات الملغاة', $cancelledBookings],
        ],
    ])

    @if(session('success'))
        <div data-cmj-popup="success" hidden>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div data-cmj-popup="error" hidden>
            {{ session('error') }}
        </div>
    @endif

    <div class="vk-body">

        <div class="vk-toolbar">

            <!-- Status Filter (plain links with the same GET "status" value) -->
            <nav class="vk-chips" aria-label="Filter by Status">
                @foreach($statusTranslations as $item => $translation)
                    <a href="{{ route('visitor.my-bookings.index', ['status' => $item]) }}"
                       class="vk-chip {{ $status === $item ? 'is-on' : '' }}"
                       data-status="{{ $item }}"
                       @if($status === $item) aria-current="page" @endif>
                        <span data-en="{{ ucfirst($item) }}"
                              data-ar="{{ $translation }}">
                            {{ ucfirst($item) }}
                        </span>
                    </a>
                @endforeach
            </nav>

            <a href="{{ route('visitor.booking.index') }}"
               class="vk-btn vk-btn--sun">
                <span aria-hidden="true">+</span>
                <span data-en="Book a Visit" data-ar="احجز زيارة">Book a Visit</span>
            </a>

        </div>

        <!-- Bookings -->
        <div class="vk-passes">

        @forelse($bookings as $booking)

            @php
                $visitDate = $booking->timeSlot
                    ? \Carbon\Carbon::parse($booking->timeSlot->start_at)
                    : null;
            @endphp

            <article class="vk-pass" data-status="{{ $booking->status }}">

                <!-- Date stub -->
                <div class="vk-pass-date">
                    @if($visitDate)
                        <span class="vk-pass-month"
                              data-en="{{ $visitDate->format('M') }}"
                              data-ar="{{ $visitDate->copy()->locale('ar')->translatedFormat('F') }}">
                            {{ $visitDate->format('M') }}
                        </span>
                        <b>{{ $visitDate->format('d') }}</b>
                        <span class="vk-pass-year">{{ $visitDate->format('Y') }}</span>
                    @else
                        <b>—</b>
                    @endif
                </div>

                <!-- Main -->
                <div class="vk-pass-main">

                    <div class="vk-pass-top">
                        <span class="vk-status" data-status="{{ $booking->status }}">
                            <i aria-hidden="true"></i>
                            <span data-en="{{ ucfirst($booking->status) }}"
                                  data-ar="{{ $statusTranslations[$booking->status] ?? $booking->status }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </span>
                        <h3 dir="ltr">{{ $booking->booking_number }}</h3>
                    </div>

                    <dl class="vk-pass-facts">
                        <div>
                            <dt data-en="Visit Date:" data-ar="تاريخ الزيارة:">Visit Date:</dt>
                            <dd>
                                @if($visitDate)
                                    <span data-en="{{ $visitDate->format('d M Y') }}"
                                          data-ar="{{ $visitDate->copy()->locale('ar')->translatedFormat('d F Y') }}">
                                        {{ $visitDate->format('d M Y') }}
                                    </span>
                                @else
                                    <span data-en="Unavailable" data-ar="غير متاح">Unavailable</span>
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt data-en="Visitors:" data-ar="عدد الزوار:">Visitors:</dt>
                            <dd>{{ $booking->visitor_count }}</dd>
                        </div>
                        <div>
                            <dt data-en="Total:" data-ar="المبلغ الإجمالي:">Total:</dt>
                            <dd>
                                {{ number_format($booking->total_price, 3) }}
                                <span data-en="JOD" data-ar="د.أ">JOD</span>
                            </dd>
                        </div>
                    </dl>

                </div>

                <!-- Actions stub -->
                <div class="vk-pass-stub">

                    <a href="{{ route('visitor.my-bookings.show', $booking->id) }}"
                       class="vk-eye"
                       title="View Details" aria-label="View Details"
                       data-title-en="View Details" data-title-ar="عرض التفاصيل"
                       data-label-en="View Details" data-label-ar="عرض التفاصيل">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>

                    <!-- Continue Payment -->
                    @if($booking->status === 'pending'
                        && $booking->payment_expires_at
                        && $booking->payment_expires_at->gte(now()->addMinutes(31)))
                        <a href="{{ route('visitor.booking.checkout', $booking->id) }}"
                           class="vk-btn vk-btn--sun"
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
                                    class="vk-btn vk-btn--danger"
                                    data-en="Cancel Booking"
                                    data-ar="إلغاء الحجز">
                                Cancel Booking
                            </button>
                        </form>
                    @endif

                </div>

            </article>

        @empty

            <div class="vk-empty">
                <img src="{{ asset('landing/images/exhibits/once-upon.jpg') }}" alt="" aria-hidden="true">
                <p data-en="No bookings found."
                   data-ar="لا توجد حجوزات.">
                    No bookings found.
                </p>
                <a href="{{ route('visitor.booking.index') }}"
                   class="vk-btn vk-btn--ink"
                   data-en="Book a Visit"
                   data-ar="احجز زيارة">
                    Book a Visit
                </a>
            </div>

        @endforelse

        </div>

        <!-- Pagination -->
        <div class="vk-pager">
            {{ $bookings->links('components.pagination.visitor') }}
        </div>

    </div>

</div>

@endsection
