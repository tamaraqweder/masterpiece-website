@extends('layouts.visitor')

@section('title', 'Notifications')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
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

    // Display-only: pick an icon tone from the notification title.
    $toneFor = function ($title) {
        $t = strtolower((string) $title);

        return match (true) {
            str_contains($t, 'payment') => ['sun', '◈'],
            str_contains($t, 'cancel'), str_contains($t, 'expire'), str_contains($t, 'reject') => ['coral', '!'],
            str_contains($t, 'reward') => ['mint', '★'],
            str_contains($t, 'review') => ['sky', '❝'],
            str_contains($t, 'confirm') => ['mint', '✓'],
            default => ['sky', '•'],
        };
    };
@endphp

<div class="vk-page vk-notifications">

    @include('visitor.partials.hero', [
        'tone' => 'sky',
        'art' => 'bell',
        'photo' => 'exhibits/tech.jpg',
        'script' => ['News from the museum', 'أخبار من المتحف'],
        'title' => ['Notifications', 'الإشعارات'],
        'lead' => ['Stay updated with your museum visits and activities.', 'تابع آخر المستجدات المتعلقة بزياراتك وأنشطتك في المتحف.'],
        'stats' => [
            ['Total Notifications', 'إجمالي الإشعارات', $totalNotifications],
            ['Unread', 'غير مقروءة', $unreadNotifications],
            ['Read', 'مقروءة', $readNotifications],
        ],
    ])

    @if(session('success'))
        <div data-cmj-popup="success" hidden>
            {{ session('success') }}
        </div>
    @endif

    <div class="vk-body vk-body--narrow">

        <div class="vk-section-head">
            <h2 data-en="All Notifications" data-ar="جميع الإشعارات">All Notifications</h2>

            {{-- Mark All as Read --}}
            @if($unreadNotifications > 0)
                <form method="POST"
                      action="{{ route('visitor.notifications.readAll') }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="vk-btn vk-btn--ink"
                            data-en="Mark All as Read"
                            data-ar="تحديد الكل كمقروء">
                        Mark All as Read
                    </button>
                </form>
            @endif
        </div>

        <ol class="vk-feed">

            @forelse($notifications as $notification)

                @php [$tone, $glyph] = $toneFor($notification->title); @endphp

                <li class="vk-feed-item {{ $notification->is_read ? 'is-read' : 'is-unread' }}">

                    <span class="vk-feed-icon vk-tone-{{ $tone }}" aria-hidden="true">{{ $glyph }}</span>

                    <div class="vk-feed-body">

                        <div class="vk-feed-top">
                            <h3 data-en="{{ $notification->title }}"
                                data-ar="{{ \App\Services\NotificationTranslationService::title($notification->title) }}">
                                {{ $notification->title }}
                            </h3>

                            {{-- Notification Status --}}
                            @if($notification->is_read)
                                <span class="vk-read-tag" data-en="Read" data-ar="مقروء">Read</span>
                            @else
                                <span class="vk-status" data-status="unread">
                                    <i aria-hidden="true"></i>
                                    <span data-en="Unread" data-ar="غير مقروء">Unread</span>
                                </span>
                            @endif
                        </div>

                        <p dir="auto"
                           data-en="{{ $notification->message }}"
                           data-ar="{{ \App\Services\NotificationTranslationService::message($notification->message) }}">
                            {{ $notification->message }}
                        </p>

                        <div class="vk-feed-foot">
                            @if($notification->created_at)
                                @php
                                    $notificationDate = $notification->created_at;
                                    $arabicDate = $notificationDate->copy()->locale('ar')->translatedFormat('d F Y');
                                    $arabicTime = $notificationDate->format('h:i')
                                        . ($notificationDate->format('A') === 'AM' ? ' صباحاً' : ' مساءً');
                                @endphp
                                <time datetime="{{ $notificationDate->toIso8601String() }}"
                                      data-en="{{ $notificationDate->format('d M Y - h:i A') }}"
                                      data-ar="{{ $arabicDate }} - {{ $arabicTime }}">
                                    {{ $notificationDate->format('d M Y - h:i A') }}
                                </time>
                            @endif

                            @unless($notification->is_read)
                                <form method="POST"
                                      action="{{ route('visitor.notifications.read', $notification->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="vk-link"
                                            data-en="Mark as Read"
                                            data-ar="تحديد كمقروء">
                                        Mark as Read
                                    </button>
                                </form>
                            @endunless
                        </div>

                    </div>

                </li>

            @empty

                <li class="vk-empty">
                    <img src="{{ asset('landing/images/exhibits/library.jpg') }}" alt="" aria-hidden="true">
                    <p data-en="You have no notifications yet."
                       data-ar="لا توجد لديك إشعارات حتى الآن.">
                        You have no notifications yet.
                    </p>
                </li>

            @endforelse

        </ol>

        {{-- Pagination --}}
        <div class="vk-pager">
            {{ $notifications->links('components.pagination.visitor') }}
        </div>

    </div>

</div>

@endsection
