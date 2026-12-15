
@extends('layouts.staff')

@php
    $ar = app()->isLocale('ar');
    $t = fn($en, $arText) => $ar ? $arText : $en;
@endphp

@section('title', $t('Booking Details', 'تفاصيل الحجز'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/staff/queue.css') }}">
    <link rel="stylesheet" href="{{ asset('css/staff/bookings.css') }}">
@endpush

@section('content')

<div class="page-heading">
    <div>
        <span class="eyebrow">{{ $t('STAFF PORTAL', 'بوابة الموظفين') }}</span>
        <h1>{{ $t('Booking Details', 'تفاصيل الحجز') }}</h1>
        <p>{{ $t('View visitor and booking information.', 'عرض معلومات الزائر والحجز.') }}</p>
    </div>

    <a href="{{ route('staff.bookings.index') }}" class="queue-btn secondary">
        {{ $t('Back to Bookings', 'العودة إلى الحجوزات') }}
    </a>
</div>

<div class="table-card booking-summary">
    <div>
        <p>{{ $t('Booking Number', 'رقم الحجز') }}</p>
        <h2>{{ $booking->booking_number }}</h2>
    </div>

    <span class="status {{ $booking->status }}">
        @switch($booking->status)
            @case('pending') {{ $t('Pending', 'قيد الانتظار') }} @break
            @case('confirmed') {{ $t('Confirmed', 'مؤكد') }} @break
            @case('waiting') {{ $t('Waiting', 'بانتظار الدخول') }} @break
            @case('inside') {{ $t('Inside', 'داخل المتحف') }} @break
            @case('completed') {{ $t('Completed', 'مكتمل') }} @break
            @case('cancelled') {{ $t('Cancelled', 'ملغي') }} @break
            @case('absent') {{ $t('Absent', 'لم يحضر') }} @break
            @default {{ ucfirst($booking->status) }}
        @endswitch
    </span>
</div>

<div class="booking-details-grid">

    <div class="table-card">
        <div class="section-heading">
            <h2>{{ $t('Visitor Information', 'معلومات الزائر') }}</h2>
        </div>

        <div class="detail-item">
            <span>{{ $t('Full Name', 'الاسم الكامل') }}</span>
            <strong>{{ $booking->user?->name ?? $t('Unavailable', 'غير متوفر') }}</strong>
        </div>

        <div class="detail-item">
            <span>{{ $t('Email Address', 'البريد الإلكتروني') }}</span>
            <strong>{{ $booking->user?->email ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>{{ $t('Phone Number', 'رقم الهاتف') }}</span>
            <strong>{{ $booking->user?->phone ?? '-' }}</strong>
        </div>
    </div>

    <div class="table-card">
        <div class="section-heading">
            <h2>{{ $t('Booking Information', 'معلومات الحجز') }}</h2>
        </div>

        <div class="detail-item">
            <span>{{ $t('Number of Visitors', 'عدد الزوار') }}</span>
            <strong>{{ $booking->visitor_count }}</strong>
        </div>

        <div class="detail-item">
            <span>{{ $t('Total Price', 'السعر الإجمالي') }}</span>
            <strong>{{ number_format($booking->total_price, 3) }} JOD</strong>
        </div>

        <div class="detail-item">
            <span>{{ $t('Visit Start', 'بداية الزيارة') }}</span>
            <strong>{{ $booking->timeSlot?->start_at ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>{{ $t('Visit End', 'نهاية الزيارة') }}</span>
            <strong>{{ $booking->timeSlot?->end_at ?? '-' }}</strong>
        </div>
    </div>

</div>

<div class="table-card booking-section">
    <div class="section-heading">
        <h2>{{ $t('Ticket Details', 'تفاصيل التذاكر') }}</h2>
        <p>{{ $t('Tickets included in this booking.', 'التذاكر المشمولة في هذا الحجز.') }}</p>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>{{ $t('Ticket Type', 'نوع التذكرة') }}</th>
                    <th>{{ $t('Quantity', 'الكمية') }}</th>
                    <th>{{ $t('Unit Price', 'سعر الوحدة') }}</th>
                    <th>{{ $t('Subtotal', 'المجموع الفرعي') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse($booking->bookingTickets as $ticket)
                    <tr>
                        <td>{{ $ticket->ticketType?->name ?? $t('Unavailable', 'غير متوفر') }}</td>
                        <td>{{ $ticket->quantity }}</td>
                        <td>{{ number_format($ticket->unit_price, 3) }} JOD</td>
                        <td>{{ number_format($ticket->subtotal, 3) }} JOD</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            {{ $t('No ticket details available.', 'لا توجد تفاصيل للتذاكر.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="3">{{ $t('Total Price', 'السعر الإجمالي') }}</th>
                    <th>{{ number_format($booking->total_price, 3) }} JOD</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="table-card booking-section">
    <div class="section-heading">
        <h2>{{ $t('Visit Timeline', 'الجدول الزمني للزيارة') }}</h2>
        <p>{{ $t('Track the booking lifecycle.', 'متابعة مراحل الحجز.') }}</p>
    </div>

    <div class="timeline">
        @php
            $events = [
                $t('Booking Created', 'تم إنشاء الحجز') => $booking->created_at,
                $t('Scheduled Visit', 'موعد الزيارة') => $booking->timeSlot?->start_at,
                $t('Checked In', 'تم تسجيل الوصول') => $booking->check_in_time,
                $t('Entered Museum', 'دخول المتحف') => $booking->entry_time,
                $t('Visit Completed', 'اكتملت الزيارة') => $booking->completion_time,
                $t('Booking Cancelled', 'تم إلغاء الحجز') => $booking->cancellation_time,
            ];
        @endphp

        @foreach($events as $label => $time)
            <div class="timeline-item {{ $time ? 'recorded' : '' }}">
                <div class="timeline-dot"></div>

                <div class="timeline-content">
                    <strong>{{ $label }}</strong>
                    <p>
                        @if($time)
                            {{ $time }}
                        @else
                            {{ $t('Not recorded', 'لم يتم التسجيل') }}
                        @endif
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
