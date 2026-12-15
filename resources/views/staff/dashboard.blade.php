
@extends('layouts.staff')

@php
    $ar = app()->isLocale('ar');
    $t = fn($en, $arText) => $ar ? $arText : $en;
@endphp

@section('title', $t('Dashboard', 'لوحة التحكم'))

@section('content')

<div class="page-heading">
    <div>
        <span class="eyebrow">{{ $t('STAFF PORTAL', 'بوابة الموظفين') }}</span>
        <h1>{{ $t('Dashboard', 'لوحة التحكم') }}</h1>
        <p>{{ $t("Monitor today's bookings and visitor activity.", 'تابع حجوزات اليوم ونشاط الزوار.') }}</p>
    </div>

    <div class="date-badge">
        {{ now()->locale($ar ? 'ar' : 'en')->translatedFormat('l, d M Y') }}
    </div>
</div>

<div class="stats-grid">

    <div class="stat-card sky">
        <p>{{ $t("Today's Bookings", 'حجوزات اليوم') }}</p>
        <h2>{{ $totalBookings }}</h2>
    </div>

    <div class="stat-card yellow">
        <p>{{ $t('Expected Visitors', 'الزوار المتوقعون') }}</p>
        <h2>{{ $expectedVisitors }}</h2>
    </div>

    <div class="stat-card sky">
        <p>{{ $t('Confirmed Bookings', 'الحجوزات المؤكدة') }}</p>
        <h2>{{ $confirmedBookings }}</h2>
    </div>

    <div class="stat-card yellow">
        <p>{{ $t('Waiting Visitors', 'الزوار المنتظرون') }}</p>
        <h2>{{ $waitingVisitors }}</h2>
    </div>

    <div class="stat-card sky">
        <p>{{ $t('Visitors Inside', 'الزوار داخل المتحف') }}</p>
        <h2>{{ $insideVisitors }}</h2>
    </div>

    <div class="stat-card cream">
        <p>{{ $t('Completed Bookings', 'الحجوزات المكتملة') }}</p>
        <h2>{{ $completedBookings }}</h2>
    </div>

    <div class="stat-card coral">
        <p>{{ $t('Cancelled Bookings', 'الحجوزات الملغاة') }}</p>
        <h2>{{ $cancelledBookings }}</h2>
    </div>

    <div class="stat-card cream">
        <p>{{ $t('Absent Bookings', 'الحجوزات التي لم يحضر أصحابها') }}</p>
        <h2>{{ $absentBookings }}</h2>
    </div>

</div>

<div class="table-card">

    <div class="section-heading">
        <h2>{{ $t("Today's Bookings", 'حجوزات اليوم') }}</h2>
        <p>{{ $t("View today's scheduled museum visits.", 'عرض زيارات المتحف المجدولة لهذا اليوم.') }}</p>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>{{ $t('Booking Number', 'رقم الحجز') }}</th>
                    <th>{{ $t('Visitor Name', 'اسم الزائر') }}</th>
                    <th>{{ $t('Time Slot', 'موعد الزيارة') }}</th>
                    <th>{{ $t('Visitors', 'عدد الزوار') }}</th>
                    <th>{{ $t('Status', 'الحالة') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->booking_number }}</td>

                        <td>
                            {{ $booking->user?->name ?? $t('Unavailable', 'غير متوفر') }}
                        </td>

                        <td>
                            @if($booking->timeSlot)
                                {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->locale($ar ? 'ar' : 'en')->translatedFormat('h:i A') }}
                                -
                                {{ \Carbon\Carbon::parse($booking->timeSlot->end_at)->locale($ar ? 'ar' : 'en')->translatedFormat('h:i A') }}
                            @else
                                {{ $t('Unavailable', 'غير متوفر') }}
                            @endif
                        </td>

                        <td>{{ $booking->visitor_count }}</td>

                        <td>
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
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            {{ $t('No bookings scheduled for today.', 'لا توجد حجوزات مجدولة لهذا اليوم.') }}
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
