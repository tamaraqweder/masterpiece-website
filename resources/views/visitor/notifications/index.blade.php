
@extends('layouts.visitor')

@section('title', 'Notifications')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/notifications.css') }}">
@endpush

@section('content')

@php

    $notificationTitles = [
        'Payment Successful' => 'تم الدفع بنجاح',
        'Booking Confirmed' => 'تم تأكيد الحجز',
        'Booking Cancelled' => 'تم إلغاء الحجز',
        'Booking Expired' => 'انتهت صلاحية الحجز',
        'Reward Earned' => 'تم اكتساب مكافأة',
        'Review Approved' => 'تم قبول التقييم',
        'Review Rejected' => 'تم رفض التقييم',
    ];

@endphp

<div class="booking-container visitor-page notifications-page">

    <h1 data-en="Notifications"
        data-ar="الإشعارات">

        Notifications

    </h1>

    <p data-en="Stay updated with your museum visits and activities."
       data-ar="تابع آخر المستجدات المتعلقة بزياراتك وأنشطتك في المتحف.">

        Stay updated with your museum visits and activities.

    </p>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- Statistics --}}

    <div class="stats-grid metric-grid">

        <div class="stat-card">

            <h3 data-en="Total Notifications"
                data-ar="إجمالي الإشعارات">

                Total Notifications

            </h3>

            <h2>{{ $totalNotifications }}</h2>

        </div>

        <div class="stat-card">

            <h3 data-en="Unread"
                data-ar="غير مقروءة">

                Unread

            </h3>

            <h2>{{ $unreadNotifications }}</h2>

        </div>

        <div class="stat-card">

            <h3 data-en="Read"
                data-ar="مقروءة">

                Read

            </h3>

            <h2>{{ $readNotifications }}</h2>

        </div>

    </div>


    {{-- Mark All as Read --}}

    @if($unreadNotifications > 0)

        <form method="POST"
              action="{{ route('visitor.notifications.readAll') }}">

            @csrf
            @method('PATCH')

            <button type="submit"
                    class="btn primary"
                    data-en="Mark All as Read"
                    data-ar="تحديد الكل كمقروء">

                Mark All as Read

            </button>

        </form>

    @endif


    {{-- All Notifications --}}

    <h2 data-en="All Notifications"
        data-ar="جميع الإشعارات">

        All Notifications

    </h2>

    @forelse($notifications as $notification)

        <div class="booking-card">

            <h3 data-en="{{ $notification->title }}"
                data-ar="{{ \App\Services\NotificationTranslationService::title($notification->title) }}">

                {{ $notification->title }}

            </h3>

            <p dir="auto"
   data-en="{{ $notification->message }}"
   data-ar="{{ \App\Services\NotificationTranslationService::message($notification->message) }}">

                {{ $notification->message }}

            </p>

            @if($notification->created_at)

                @php

                    $notificationDate = $notification->created_at;

                    $arabicDate = $notificationDate
                        ->copy()
                        ->locale('ar')
                        ->translatedFormat('d F Y');

                    $arabicTime = $notificationDate->format('h:i')
                        . ($notificationDate->format('A') === 'AM'
                            ? ' صباحاً'
                            : ' مساءً');

                @endphp

                <p data-en="{{ $notificationDate->format('d M Y - h:i A') }}"
                   data-ar="{{ $arabicDate }} - {{ $arabicTime }}">

                    {{ $notificationDate->format('d M Y - h:i A') }}

                </p>

            @endif


            {{-- Notification Status --}}

            @if($notification->is_read)

                <span data-en="Read"
                      data-ar="مقروء">

                    Read

                </span>

            @else

                <span class="status-text"
                      data-en="Unread"
                      data-ar="غير مقروء">

                    Unread

                </span>

                <form method="POST"
                      action="{{ route('visitor.notifications.read', $notification->id) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="btn primary"
                            data-en="Mark as Read"
                            data-ar="تحديد كمقروء">

                        Mark as Read

                    </button>

                </form>

            @endif

        </div>

    @empty

        <div class="booking-card">

            <p data-en="You have no notifications yet."
               data-ar="لا توجد لديك إشعارات حتى الآن.">

                You have no notifications yet.

            </p>

        </div>

    @endforelse


    {{-- Pagination --}}

    <div class="pagination-container">

        {{ $notifications->links('components.pagination.visitor') }}

    </div>

</div>

@endsection
