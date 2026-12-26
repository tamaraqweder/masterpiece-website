
@extends('layouts.staff')

@php
    $ar = app()->isLocale('ar');
    $t = fn($en, $arText) => $ar ? $arText : $en;
@endphp

@section('title', $t('Bookings Management', 'إدارة الحجوزات'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/staff/queue.css') }}">
@endpush

@section('content')

<div class="page-heading">
    <div>
        <span class="eyebrow">{{ $t('STAFF PORTAL', 'بوابة الموظفين') }}</span>
        <h1>{{ $t('Bookings Management', 'إدارة الحجوزات') }}</h1>
        <p>{{ $t('View and monitor museum visitor bookings.', 'عرض ومتابعة حجوزات زوار المتحف.') }}</p>
    </div>

    <div class="date-badge">
        {{ now()->locale($ar ? 'ar' : 'en')->translatedFormat('l, d M Y') }}
    </div>
</div>

@if($errors->any())
    <div data-cmj-popup="error" hidden>
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="stats-grid">

    <div class="stat-card cream">
        <p>{{ $t('Total Bookings', 'إجمالي الحجوزات') }}</p>
        <h2>{{ $totalBookings }}</h2>
    </div>

    <div class="stat-card sky">
        <p>{{ $t('Confirmed Bookings', 'الحجوزات المؤكدة') }}</p>
        <h2>{{ $confirmedCount }}</h2>
    </div>

    <div class="stat-card yellow">
        <p>{{ $t('Completed Bookings', 'الحجوزات المكتملة') }}</p>
        <h2>{{ $completedCount }}</h2>
    </div>

    <div class="stat-card coral">
        <p>{{ $t('Cancelled Bookings', 'الحجوزات الملغاة') }}</p>
        <h2>{{ $cancelledCount }}</h2>
    </div>

</div>

<div class="table-card queue-filters">

    <div class="section-heading">
        <h2>{{ $t('Search & Filters', 'البحث والتصفية') }}</h2>
        <p>{{ $t('Find bookings using the filters below.', 'ابحث عن الحجوزات باستخدام خيارات التصفية التالية.') }}</p>
    </div>

    <form method="GET"
          action="{{ route('staff.bookings.index') }}"
          class="filter-form">

        <div class="filter-group">
            <label for="search">{{ $t('Search Booking', 'البحث عن حجز') }}</label>
            <input type="text"
                   id="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="{{ $t('Visitor name or booking number', 'اسم الزائر أو رقم الحجز') }}">
        </div>

        <div class="filter-group">
            <label for="date">{{ $t('Visit Date', 'تاريخ الزيارة') }}</label>
            <input type="date" id="date" name="date" value="{{ $date }}">
        </div>

        <div class="filter-group">
            <label for="status">{{ $t('Status', 'الحالة') }}</label>

            <select name="status" id="status">
                <option value="all" @selected($status === 'all')>{{ $t('All Statuses', 'كل الحالات') }}</option>
                <option value="pending" @selected($status === 'pending')>{{ $t('Pending', 'قيد الانتظار') }}</option>
                <option value="confirmed" @selected($status === 'confirmed')>{{ $t('Confirmed', 'مؤكد') }}</option>
                <option value="waiting" @selected($status === 'waiting')>{{ $t('Waiting', 'بانتظار الدخول') }}</option>
                <option value="inside" @selected($status === 'inside')>{{ $t('Inside', 'داخل المتحف') }}</option>
                <option value="completed" @selected($status === 'completed')>{{ $t('Completed', 'مكتمل') }}</option>
                <option value="cancelled" @selected($status === 'cancelled')>{{ $t('Cancelled', 'ملغي') }}</option>
                <option value="absent" @selected($status === 'absent')>{{ $t('Absent', 'لم يحضر') }}</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="sort">{{ $t('Sort By', 'ترتيب حسب') }}</label>

            <select name="sort" id="sort">
                <option value="desc" @selected($sort === 'desc')>{{ $t('Newest First', 'الأحدث أولاً') }}</option>
                <option value="asc" @selected($sort === 'asc')>{{ $t('Oldest First', 'الأقدم أولاً') }}</option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="queue-btn primary">
                {{ $t('Apply Filters', 'تطبيق التصفية') }}
            </button>

            <a href="{{ route('staff.bookings.index') }}" class="queue-btn secondary">
                {{ $t('Reset', 'إعادة تعيين') }}
            </a>
        </div>

    </form>
</div>

<div class="table-card queue-table">

    <div class="queue-table-heading">
        <div>
            <h2>{{ $t('All Bookings', 'جميع الحجوزات') }}</h2>
            <p>{{ $t('View registered museum visits.', 'عرض زيارات المتحف المسجلة.') }}</p>
        </div>

        <span class="queue-count inside">
            {{ $bookings->total() }} {{ $t('Bookings', 'حجز') }}
        </span>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>{{ $t('Booking Number', 'رقم الحجز') }}</th>
                    <th>{{ $t('Visitor Name', 'اسم الزائر') }}</th>
                    <th>{{ $t('Visitors', 'عدد الزوار') }}</th>
                    <th>{{ $t('Visit Date', 'تاريخ الزيارة') }}</th>
                    <th>{{ $t('Total Price', 'السعر الإجمالي') }}</th>
                    <th>{{ $t('Status', 'الحالة') }}</th>
                    <th>{{ $t('Created At', 'تاريخ الإنشاء') }}</th>
                    <th>{{ $t('Action', 'الإجراء') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>
                            <span class="booking-reference" title="{{ $booking->booking_number }}">
                                {{ $booking->booking_number }}
                            </span>
                        </td>

                        <td class="visitor-name">
                            {{ $booking->user?->name ?? $t('Unavailable', 'غير متوفر') }}
                        </td>

                        <td>
                            <span class="visitor-number">{{ $booking->visitor_count }}</span>
                        </td>

                        <td class="queue-date">
                            {{ $booking->timeSlot?->start_at ?? '-' }}
                        </td>

                        <td>
                            {{ number_format($booking->total_price, 3) }} JOD
                        </td>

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

                        <td class="queue-date">
                            {{ $booking->created_at?->locale($ar ? 'ar' : 'en')->translatedFormat('d M Y, H:i') }}
                        </td>

                        <td>
                            <a href="{{ route('staff.bookings.show', $booking->id) }}"
                               class="queue-btn primary mp-eye"
                               title="{{ $t('View Details', 'عرض التفاصيل') }}"
                               aria-label="{{ $t('View Details', 'عرض التفاصيل') }}">
                                <svg class="mp-eye-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            {{ $t('No bookings found.', 'لم يتم العثور على حجوزات.') }}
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
