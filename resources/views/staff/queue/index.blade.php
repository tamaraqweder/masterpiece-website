
@extends('layouts.staff')

@php
    $ar = app()->isLocale('ar');
    $t = fn($en, $arText) => $ar ? $arText : $en;
@endphp

@section('title', $t('Queue Management', 'إدارة الطابور'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/staff/queue.css') }}">
@endpush

@section('content')

<div class="page-heading">
    <div>
        <span class="eyebrow">{{ $t('STAFF PORTAL', 'بوابة الموظفين') }}</span>
        <h1>{{ $t('Queue Management', 'إدارة الطابور') }}</h1>
        <p>{{ $t('Monitor visitor arrivals, entry and completed visits.', 'متابعة وصول الزوار ودخولهم والزيارات المكتملة.') }}</p>
    </div>

    <div class="date-badge">
        {{ now()->locale($ar ? 'ar' : 'en')->translatedFormat('l, d M Y') }}
    </div>
</div>

@if(session('success'))
    <div data-cmj-popup="success" hidden>{{ session('success') }}</div>
@endif

@if($errors->any())
    <div data-cmj-popup="error" hidden>
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="stats-grid">
    <div class="stat-card yellow">
        <p>{{ $t('Waiting Bookings', 'الحجوزات المنتظرة') }}</p>
        <h2>{{ $waitingCount }}</h2>
    </div>

    <div class="stat-card yellow">
        <p>{{ $t('Waiting Visitors', 'الزوار المنتظرون') }}</p>
        <h2>{{ $waitingVisitors }}</h2>
    </div>

    <div class="stat-card sky">
        <p>{{ $t('Inside Bookings', 'الحجوزات داخل المتحف') }}</p>
        <h2>{{ $insideCount }}</h2>
    </div>

    <div class="stat-card sky">
        <p>{{ $t('Inside Visitors', 'الزوار داخل المتحف') }}</p>
        <h2>{{ $insideVisitors }}</h2>
    </div>
</div>

<div class="table-card queue-filters">
    <div class="section-heading">
        <h2>{{ $t('Search & Filters', 'البحث والتصفية') }}</h2>
        <p>{{ $t('Find and filter visitor bookings.', 'البحث عن حجوزات الزوار وتصفيتها.') }}</p>
    </div>

    <form method="GET" action="{{ route('staff.queue.index') }}" class="filter-form">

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
                <option value="waiting" @selected($status === 'waiting')>{{ $t('Waiting', 'بانتظار الدخول') }}</option>
                <option value="inside" @selected($status === 'inside')>{{ $t('Inside', 'داخل المتحف') }}</option>
            </select>
        </div>

        <div class="filter-group">
            <label for="sort">{{ $t('Sort By', 'ترتيب حسب') }}</label>

            <select name="sort" id="sort">
                <option value="asc" @selected($sort === 'asc')>{{ $t('Oldest First', 'الأقدم أولاً') }}</option>
                <option value="desc" @selected($sort === 'desc')>{{ $t('Newest First', 'الأحدث أولاً') }}</option>
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="queue-btn primary">
                {{ $t('Apply Filters', 'تطبيق التصفية') }}
            </button>

            <a href="{{ route('staff.queue.index') }}" class="queue-btn secondary">
                {{ $t('Reset', 'إعادة تعيين') }}
            </a>
        </div>

    </form>
</div>

@if($status === 'all' || $status === 'waiting')
<div class="table-card queue-table">

    <div class="queue-table-heading">
        <div>
            <h2>{{ $t('Waiting Queue', 'قائمة الانتظار') }}</h2>
            <p>{{ $t('Visitors waiting to enter the museum.', 'الزوار الذين ينتظرون الدخول إلى المتحف.') }}</p>
        </div>

        <span class="queue-count waiting">
            {{ $waitingBookings->total() }} {{ $t('Bookings', 'حجز') }}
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
                    <th>{{ $t('Check-in Time', 'وقت تسجيل الوصول') }}</th>
                    <th>{{ $t('Status', 'الحالة') }}</th>
                    <th>{{ $t('Action', 'الإجراء') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse($waitingBookings as $booking)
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

                        <td class="queue-date">{{ $booking->timeSlot?->start_at ?? '-' }}</td>
                        <td class="queue-date">{{ $booking->check_in_time ?? '-' }}</td>

                        <td>
                            <span class="status waiting">{{ $t('Waiting', 'بانتظار الدخول') }}</span>
                        </td>

                        <td>
                            <form method="POST" action="{{ route('staff.queue.allowEntry', $booking->id) }}">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="queue-btn entry">
                                    {{ $t('Allow Entry', 'السماح بالدخول') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            {{ $t('No waiting bookings found.', 'لا توجد حجوزات بانتظار الدخول.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        {{ $waitingBookings->links('components.pagination.visitor') }}
    </div>
</div>
@endif

@if($status === 'all' || $status === 'inside')
<div class="table-card queue-table">

    <div class="queue-table-heading">
        <div>
            <h2>{{ $t('Inside Visitors', 'الزوار داخل المتحف') }}</h2>
            <p>{{ $t('Visitors currently inside the museum.', 'الزوار الموجودون حالياً داخل المتحف.') }}</p>
        </div>

        <span class="queue-count inside">
            {{ $insideBookings->total() }} {{ $t('Bookings', 'حجز') }}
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
                    <th>{{ $t('Entry Time', 'وقت الدخول') }}</th>
                    <th>{{ $t('Status', 'الحالة') }}</th>
                    <th>{{ $t('Action', 'الإجراء') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse($insideBookings as $booking)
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

                        <td class="queue-date">{{ $booking->timeSlot?->start_at ?? '-' }}</td>
                        <td class="queue-date">{{ $booking->entry_time ?? '-' }}</td>

                        <td>
                            <span class="status inside">{{ $t('Inside', 'داخل المتحف') }}</span>
                        </td>

                        <td>
                            <form method="POST" action="{{ route('staff.queue.completeVisit', $booking->id) }}">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="queue-btn complete">
                                    {{ $t('Complete Visit', 'إنهاء الزيارة') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            {{ $t('No inside bookings found.', 'لا توجد حجوزات لزوار داخل المتحف.') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-container">
        {{ $insideBookings->links('components.pagination.visitor') }}
    </div>
</div>
@endif

@endsection
