@extends('layouts.visitor')

@section('title', 'Home')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-home.css') }}">
@endpush

@section('content')

@php
    $arabicDate = function ($date, $format = 'l، d F Y') {
        return \Carbon\Carbon::parse($date)
            ->locale('ar')
            ->translatedFormat($format);
    };

    $arabicTime = function ($date) {
        $time = \Carbon\Carbon::parse($date);

        return $time->format('h:i')
            . ($time->format('A') === 'AM'
                ? ' صباحاً'
                : ' مساءً');
    };

    $hour = now('Asia/Amman')->hour;
    $greet = $hour < 12
        ? ['Good morning', 'صباح الخير']
        : ($hour < 18 ? ['Good afternoon', 'مساء الخير'] : ['Good evening', 'مساء الخير']);
@endphp

<div class="vk-page vh-home">

    <!-- ============ HERO ============ -->
    <section class="vh-hero vk-body">

        <div class="vh-hello">
            <p class="vh-greet" data-en="{{ $greet[0] }}," data-ar="{{ $greet[1] }}،">{{ $greet[0] }},</p>
            <h1>
                <bdi class="vh-name">{{ ucfirst($user->name) }}</bdi>
                <span class="vh-title"
                      data-en="A world of discovery awaits."
                      data-ar="عالم من الاكتشافات بانتظارك.">
                    A world of discovery awaits.
                </span>
            </h1>
            <p class="vh-lead"
               data-en="Play, learn and explore together. Plan your museum visit and discover new adventures with your little explorers."
               data-ar="العب وتعلم واستكشف معنا. خطط لزيارتك واكتشف مغامرات جديدة مع مستكشفيك الصغار.">
                Play, learn and explore together.
                Plan your museum visit and discover new
                adventures with your little explorers.
            </p>
            <div class="vh-cta">
                <a href="{{ route('visitor.booking.index') }}"
                   class="vk-btn vk-btn--ink"
                   data-en="Book your visit"
                   data-ar="احجز زيارتك">
                    Book your visit
                </a>
                <a href="{{ route('visitor.passports.index') }}"
                   class="vk-btn vk-btn--ghost"
                   data-en="Adventure Passport"
                   data-ar="جواز المغامرات">
                    Adventure Passport
                </a>
            </div>
        </div>

        <div class="vh-photo">
            <img src="{{ asset('landing/images/museum.png') }}"
                 alt="Children's Museum Jordan"
                 data-label-en="Children's Museum Jordan"
                 data-label-ar="متحف الأطفال الأردن">

            <!-- Your Next Visit -->
            <div class="vh-next" id="my-bookings">
                @if($upcomingBooking)
                    @php
                        $bookingStart = \Carbon\Carbon::parse($upcomingBooking->start_at);
                        $bookingEnd = \Carbon\Carbon::parse($upcomingBooking->end_at);
                    @endphp

                    <span class="vh-next-date" aria-hidden="true">
                        <small data-en="{{ $bookingStart->format('M') }}"
                               data-ar="{{ $arabicDate($bookingStart, 'M') }}">{{ $bookingStart->format('M') }}</small>
                        <b>{{ $bookingStart->format('d') }}</b>
                    </span>

                    <div class="vh-next-info">
                        <small data-en="Your next visit" data-ar="زيارتك القادمة">Your next visit</small>
                        <strong data-en="{{ $bookingStart->format('D, d M Y') }}"
                                data-ar="{{ $arabicDate($bookingStart) }}">
                            {{ $bookingStart->format('D, d M Y') }}
                        </strong>
                        <span>
                            <span data-en="{{ $bookingStart->format('h:i A') }} - {{ $bookingEnd->format('h:i A') }}"
                                  data-ar="{{ $arabicTime($bookingStart) }} - {{ $arabicTime($bookingEnd) }}">
                                {{ $bookingStart->format('h:i A') }} - {{ $bookingEnd->format('h:i A') }}
                            </span>
                            ·
                            {{ $upcomingBooking->visitor_count }}
                            <span data-en="Visitors" data-ar="الزوار">Visitors</span>
                        </span>
                        <span class="vh-next-no" dir="ltr">{{ $upcomingBooking->booking_number }}</span>
                    </div>

                    <a href="{{ route('visitor.my-bookings.index') }}"
                       class="vk-eye"
                       title="View my bookings" aria-label="View my bookings"
                       data-title-en="View my bookings" data-title-ar="عرض حجوزاتي"
                       data-label-en="View my bookings" data-label-ar="عرض حجوزاتي">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>
                @else
                    <div class="vh-next-info">
                        <strong data-en="No upcoming visit" data-ar="لا توجد زيارة قادمة">No upcoming visit</strong>
                        <span data-en="Your next adventure starts here."
                              data-ar="مغامرتك القادمة تبدأ هنا.">
                            Your next adventure starts here.
                        </span>
                    </div>
                    <a href="{{ route('visitor.booking.index') }}"
                       class="vh-next-link"
                       data-en="Plan your visit →"
                       data-ar="خطط لزيارتك ←">
                        Plan your visit →
                    </a>
                @endif
            </div>
        </div>

    </section>

    <!-- ============ CHOOSE A TIME ============ -->
    <section class="vh-section vk-body" id="available-slots">

        <header class="vh-head">
            <h2 data-en="Choose a time" data-ar="اختر موعدك">Choose a time</h2>
            <span class="vh-count">
                {{ $availableSlots->count() }}
                <span data-en="Open visits" data-ar="مواعيد متاحة">Open visits</span>
            </span>
        </header>

        @if($availableSlots->isNotEmpty())

            <div class="vh-slots">

                <div class="vh-days strip">
                    @foreach($availableSlots as $slot)
                        @php $slotStart = \Carbon\Carbon::parse($slot->start_at); @endphp
                        <button type="button"
                                class="day"
                                data-slot="{{ $slot->id }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            <small data-en="{{ $slotStart->format('D') }}"
                                   data-ar="{{ $arabicDate($slotStart, 'D') }}">
                                {{ $slotStart->format('D') }}
                            </small>
                            <b>{{ $slotStart->format('d') }}</b>
                            <small data-en="{{ $slotStart->format('M') }}"
                                   data-ar="{{ $arabicDate($slotStart, 'M') }}">
                                {{ $slotStart->format('M') }}
                            </small>
                        </button>
                    @endforeach
                </div>

                @foreach($availableSlots as $slot)
                    @php
                        $slotStart = \Carbon\Carbon::parse($slot->start_at);
                        $slotEnd = \Carbon\Carbon::parse($slot->end_at);
                    @endphp
                    <div class="sl-detail vh-slot"
                         id="slot-{{ $slot->id }}"
                         @if(!$loop->first) hidden @endif>
                        <div>
                            <strong data-en="{{ $slotStart->format('D, d M Y') }}"
                                    data-ar="{{ $arabicDate($slotStart) }}">
                                {{ $slotStart->format('D, d M Y') }}
                            </strong>
                            <span data-en="{{ $slotStart->format('h:i A') }} - {{ $slotEnd->format('h:i A') }}"
                                  data-ar="{{ $arabicTime($slotStart) }} - {{ $arabicTime($slotEnd) }}">
                                {{ $slotStart->format('h:i A') }} - {{ $slotEnd->format('h:i A') }}
                            </span>
                        </div>
                        <span class="vh-places">
                            {{ $slot->remaining_capacity }}
                            <span data-en="Places left" data-ar="أماكن متبقية">Places left</span>
                        </span>
                        <a href="{{ route('visitor.booking.index', ['time_slot_id' => $slot->id]) }}"
                           class="vk-btn vk-btn--sun"
                           data-en="Book this visit"
                           data-ar="احجز هذه الزيارة">
                            Book this visit
                        </a>
                    </div>
                @endforeach

            </div>

        @else
            <p class="vh-empty"
               data-en="No available visits right now."
               data-ar="لا توجد مواعيد متاحة حاليًا.">
                No available visits right now.
            </p>
        @endif

    </section>

    <!-- ============ PASSPORT ============ -->
    <section class="vh-section vk-body" id="passports">

        <div class="vh-passport" id="rewards">

            <div class="vh-passport-copy">
                <h2 data-en="The Adventure Passport" data-ar="جواز المغامرات">The Adventure Passport</h2>
                <p data-en="Little explorers, big achievements."
                   data-ar="مستكشفون صغار، إنجازات كبيرة.">
                    Little explorers, big achievements.
                </p>
                <p class="vh-note"
                   data-en="Points accumulate and are never spent. Rewards are earned automatically."
                   data-ar="النقاط تتراكم ولا يتم خصمها، ويتم اكتساب المكافآت تلقائيًا.">
                    Points accumulate and are never spent. Rewards are earned automatically.
                </p>
            </div>

            <dl class="vh-figures">
                <div>
                    <dt data-en="Total points" data-ar="مجموع النقاط">Total points</dt>
                    <dd>{{ $totalPoints }}</dd>
                </div>
                <div>
                    <dt data-en="Children" data-ar="الأطفال">Children</dt>
                    <dd>{{ $totalChildren }}</dd>
                </div>
                <div>
                    <dt data-en="Ready to collect" data-ar="جاهزة للاستلام">Ready to collect</dt>
                    <dd>{{ $earnedRewards }}</dd>
                </div>
                <div>
                    <dt data-en="Collected" data-ar="تم استلامها">Collected</dt>
                    <dd>{{ $receivedRewards }}</dd>
                </div>
            </dl>

            <div class="vh-passport-actions">
                <a href="{{ route('visitor.passports.index') }}"
                   class="vk-btn vk-btn--ink"
                   data-en="Open passport"
                   data-ar="افتح الجواز">
                    Open passport
                </a>
                <a href="{{ route('visitor.rewards.index') }}"
                   class="vk-btn vk-btn--ghost"
                   data-en="My rewards"
                   data-ar="مكافآتي">
                    My rewards
                </a>
            </div>

        </div>

    </section>

    <!-- ============ CAMPAIGNS ============ -->
    <section class="vh-section vk-body" id="campaigns">

        <header class="vh-head">
            <h2 data-en="What's happening at the museum?" data-ar="ماذا يحدث في المتحف؟">What's happening at the museum?</h2>
        </header>

        <div class="vh-events">
            @forelse($activeCampaigns as $campaign)
                <article class="vh-event">
                    <img src="{{ asset('storage/' . $campaign->poster_image) }}"
                         alt="{{ $campaign->title }}"
                         loading="lazy">
                    <div>
                        <small>
                            @if($campaign->start_date)
                                <span data-en="{{ \Carbon\Carbon::parse($campaign->start_date)->format('d M Y') }}"
                                      data-ar="{{ $arabicDate($campaign->start_date, 'd F Y') }}">
                                    {{ \Carbon\Carbon::parse($campaign->start_date)->format('d M Y') }}
                                </span>
                            @endif
                            @if($campaign->end_date)
                                —
                                <span data-en="{{ \Carbon\Carbon::parse($campaign->end_date)->format('d M Y') }}"
                                      data-ar="{{ $arabicDate($campaign->end_date, 'd F Y') }}">
                                    {{ \Carbon\Carbon::parse($campaign->end_date)->format('d M Y') }}
                                </span>
                            @endif
                        </small>
                        <h3 dir="auto">{{ $campaign->title }}</h3>
                        <p dir="auto">{{ $campaign->description }}</p>
                    </div>
                </article>
            @empty
                <p class="vh-empty"
                   data-en="New adventures are coming soon."
                   data-ar="مغامرات جديدة قريبًا.">
                    New adventures are coming soon.
                </p>
            @endforelse
        </div>

    </section>

</div>

@endsection
