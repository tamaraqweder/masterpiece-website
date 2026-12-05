
@extends('layouts.visitor')

@section('title', 'Home')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/home.css') }}">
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

@endphp


<!-- Hero -->

<section class="hero wrap">

    <div class="hero-copy">

        <span class="eyebrow"
              data-en="Your adventure starts here"
              data-ar="مغامرتك تبدأ هنا">

            Your adventure starts here

        </span>

        <h1>

            <span data-en="Hi"
                  data-ar="مرحبًا">
                Hi
            </span>

            <bdi>{{ ucfirst($user->name) }}</bdi>,

            <span class="hero-title"
                  data-en="A world of discovery awaits."
                  data-ar="عالم من الاكتشافات بانتظارك.">

                A world of discovery awaits.

            </span>

        </h1>

        <p data-en="Play, learn and explore together. Plan your museum visit and discover new adventures with your little explorers."
           data-ar="العب وتعلم واستكشف معنا. خطط لزيارتك واكتشف مغامرات جديدة مع مستكشفيك الصغار.">

            Play, learn and explore together.
            Plan your museum visit and discover new
            adventures with your little explorers.

        </p>

        <div class="hero-actions">

            <a href="{{ route('visitor.booking.index') }}"
               class="btn primary"
               data-en="Book your visit"
               data-ar="احجز زيارتك">

                Book your visit

            </a>

            <a href="{{ route('visitor.passports.index') }}"
               class="btn ghost"
               data-en="Adventure Passport"
               data-ar="جواز المغامرات">

                Adventure Passport

            </a>

        </div>

    </div>

    <div class="hero-visual">

        <span class="hero-sun"></span>

        <img src="{{ asset('landing/images/museum.png') }}"
             alt="Children's Museum Jordan"
             data-label-en="Children's Museum Jordan"
             data-label-ar="متحف الأطفال الأردن">

    </div>

</section>


<!-- Your Next Visit -->

<section class="visit wrap" id="my-bookings">

    <div class="visit-in">

        <div class="tk-side">

            <span class="eyebrow"
                  data-en="Your ticket"
                  data-ar="تذكرتك">

                Your ticket

            </span>

            <h2 class="section-title"
                data-en="Your next visit"
                data-ar="زيارتك القادمة">

                Your next visit

            </h2>

            @if($upcomingBooking)

                @php

                    $bookingStart = \Carbon\Carbon::parse(
                        $upcomingBooking->start_at
                    );

                    $bookingEnd = \Carbon\Carbon::parse(
                        $upcomingBooking->end_at
                    );

                @endphp

                <div class="tk">

                    <div class="tk-main">

                        <small data-en="Booking number"
                               data-ar="رقم الحجز">

                            Booking number

                        </small>

                        <b class="tk-no" dir="ltr">

                            {{ $upcomingBooking->booking_number }}

                        </b>

                        <p data-en="{{ $bookingStart->format('D, d M Y') }}"
                           data-ar="{{ $arabicDate($bookingStart) }}">

                            {{ $bookingStart->format('D, d M Y') }}

                        </p>

                        <p data-en="{{ $bookingStart->format('h:i A') }} - {{ $bookingEnd->format('h:i A') }}"
                           data-ar="{{ $arabicTime($bookingStart) }} - {{ $arabicTime($bookingEnd) }}">

                            {{ $bookingStart->format('h:i A') }}
                            -
                            {{ $bookingEnd->format('h:i A') }}

                        </p>

                        <span class="booking-status confirmed"
                              data-en="Confirmed"
                              data-ar="مؤكد">

                            Confirmed

                        </span>

                    </div>

                    <div class="tk-stub">

                        <b>{{ $upcomingBooking->visitor_count }}</b>

                        <small data-en="Visitors"
                               data-ar="الزوار">

                            Visitors

                        </small>

                    </div>

                </div>

                <div class="hero-actions">

                    <a href="{{ route('visitor.my-bookings.index') }}"
                       class="btn primary sm"
                       data-en="View my bookings"
                       data-ar="عرض حجوزاتي">

                        View my bookings

                    </a>

                </div>

            @else

                <div class="tk-empty">

                    <b data-en="No upcoming visit"
                       data-ar="لا توجد زيارة قادمة">

                        No upcoming visit

                    </b>

                    <p data-en="Your next adventure starts here."
                       data-ar="مغامرتك القادمة تبدأ هنا.">

                        Your next adventure starts here.

                    </p>

                    <a href="{{ route('visitor.booking.index') }}"
                       data-en="Plan your visit →"
                       data-ar="خطط لزيارتك ←">

                        Plan your visit →

                    </a>

                </div>

            @endif

        </div>


        <!-- Available Time Slots -->

        <div class="sl-side" id="available-slots">

            <div class="sl-top">

                <h2 class="section-title"
                    data-en="Choose a time"
                    data-ar="اختر موعدك">

                    Choose a time

                </h2>

                <small class="slot-count">

                    {{ $availableSlots->count() }}

                    <span data-en="Open visits"
                          data-ar="مواعيد متاحة">

                        Open visits

                    </span>

                </small>

            </div>

            @if($availableSlots->isNotEmpty())

                <div class="slot-layout">

                    <div class="strip">

                        @foreach($availableSlots as $slot)

                            @php

                                $slotStart = \Carbon\Carbon::parse(
                                    $slot->start_at
                                );

                            @endphp

                            <button type="button"
                                    class="day"
                                    data-slot="{{ $slot->id }}"
                                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">

                                <small data-en="{{ $slotStart->format('D') }}"
                                       data-ar="{{ $arabicDate($slotStart, 'D') }}">

                                    {{ $slotStart->format('D') }}

                                </small>

                                <b>

                                    {{ $slotStart->format('d') }}

                                </b>

                                <span data-en="{{ $slotStart->format('M') }}"
                                      data-ar="{{ $arabicDate($slotStart, 'M') }}">

                                    {{ $slotStart->format('M') }}

                                </span>

                            </button>

                        @endforeach

                    </div>

                    <div class="slot-details">

                        @foreach($availableSlots as $slot)

                            @php

                                $slotStart = \Carbon\Carbon::parse(
                                    $slot->start_at
                                );

                                $slotEnd = \Carbon\Carbon::parse(
                                    $slot->end_at
                                );

                            @endphp

                            <div class="sl-detail"
                                 id="slot-{{ $slot->id }}"
                                 @if(!$loop->first) hidden @endif>

                                <b data-en="{{ $slotStart->format('D, d M Y') }}"
                                   data-ar="{{ $arabicDate($slotStart) }}">

                                    {{ $slotStart->format('D, d M Y') }}

                                </b>

                                <p data-en="{{ $slotStart->format('h:i A') }} - {{ $slotEnd->format('h:i A') }}"
                                   data-ar="{{ $arabicTime($slotStart) }} - {{ $arabicTime($slotEnd) }}">

                                    {{ $slotStart->format('h:i A') }}
                                    -
                                    {{ $slotEnd->format('h:i A') }}

                                </p>

                                <p class="places">

                                    {{ $slot->remaining_capacity }}

                                    <span data-en="Places left"
                                          data-ar="أماكن متبقية">

                                        Places left

                                    </span>

                                </p>

                                <a href="{{ route('visitor.booking.index', ['time_slot_id' => $slot->id]) }}"
                                   class="btn primary"
                                   data-en="Book this visit"
                                   data-ar="احجز هذه الزيارة">

                                    Book this visit

                                </a>

                            </div>

                        @endforeach

                    </div>

                </div>

            @else

                <div class="empty-state"
                     data-en="No available visits right now."
                     data-ar="لا توجد مواعيد متاحة حاليًا.">

                    No available visits right now.

                </div>

            @endif

        </div>

    </div>

</section>


<!-- Museum Campaigns -->

<section class="campaigns wrap" id="campaigns">

    <div class="sec-h">

        <span class="eyebrow"
              data-en="Discover something new"
              data-ar="اكتشف شيئًا جديدًا">

            Discover something new

        </span>

        <h2 class="t-2"
            data-en="What's happening at the museum?"
            data-ar="ماذا يحدث في المتحف؟">

            What's happening at the museum?

        </h2>

        <p data-en="Workshops, special events and new adventures."
           data-ar="ورش عمل وفعاليات خاصة ومغامرات جديدة.">

            Workshops, special events and new adventures.

        </p>

    </div>

    <div class="campaign-grid">

        @forelse($activeCampaigns as $campaign)

            <article class="campaign-card">

                <div class="campaign-poster">

                    <img src="{{ asset('storage/' . $campaign->poster_image) }}"
                         alt="{{ $campaign->title }}"
                         loading="lazy">

                </div>

                <div class="campaign-content">

                    <h3 dir="auto">
                        {{ $campaign->title }}
                    </h3>

                    <p dir="auto">
                        {{ $campaign->description }}
                    </p>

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

                </div>

            </article>

        @empty

            <div class="empty-state">

                <h3 data-en="New adventures are coming soon."
                    data-ar="مغامرات جديدة قريبًا.">

                    New adventures are coming soon.

                </h3>

            </div>

        @endforelse

    </div>

</section>


<!-- Adventure Passport -->

<section class="passport-section" id="passports">

    <div class="wrap passport-layout">

        <div class="passport-intro">

            <div class="passport-cover">

                <b>CMJ Q</b>

                <svg viewBox="0 0 64 64"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2">

                    <circle cx="32" cy="32" r="25"/>

                    <ellipse cx="32" cy="32" rx="12" ry="25"/>

                    <path d="M7 32H57M12 18H52M12 46H52"/>

                </svg>

                <strong data-en="Adventure Passport"
                        data-ar="جواز المغامرات">

                    Adventure Passport

                </strong>

            </div>

            <div class="passport-copy">

                <span class="eyebrow"
                      data-en="Little explorers"
                      data-ar="المستكشفون الصغار">

                    Little explorers

                </span>

                <h2 data-en="The Adventure Passport"
                    data-ar="جواز المغامرات">

                    The Adventure Passport

                </h2>

                <p data-en="Little explorers, big achievements."
                   data-ar="مستكشفون صغار، إنجازات كبيرة.">

                    Little explorers, big achievements.

                </p>

                <div class="passport-rule">

                    <span>&#10003;</span>

                    <small data-en="Points accumulate and are never spent."
                           data-ar="النقاط تتراكم ولا يتم خصمها.">

                        Points accumulate and are never spent.

                    </small>

                </div>

                <div class="passport-rule">

                    <span>&#10003;</span>

                    <small data-en="Rewards are earned automatically."
                           data-ar="يتم اكتساب المكافآت تلقائيًا.">

                        Rewards are earned automatically.

                    </small>

                </div>

                <div class="hero-actions">

                    <a href="{{ route('visitor.passports.index') }}"
                       class="btn primary sm"
                       data-en="Open passport"
                       data-ar="افتح الجواز">

                        Open passport

                    </a>

                </div>

            </div>

        </div>


        <!-- Passport Book -->

        <div class="passport-book" id="rewards">

            <div class="passport-page">

                <h3 data-en="Explorer family"
                    data-ar="عائلة المستكشفين">

                    Explorer family

                </h3>

                <div class="passport-holder">

                    <span class="parent-avatar">

                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}

                    </span>

                    <div>

                        <small data-en="Parent"
                               data-ar="ولي الأمر">

                            Parent

                        </small>

                        <b dir="auto">
                            {{ $user->name }}
                        </b>

                    </div>

                </div>

                <div class="children">

                    @foreach($childPassports->take(5) as $child)

                        <span class="child-avatar"
                              title="{{ $child->name }}">

                            {{ mb_substr($child->name, 0, 1) }}

                        </span>

                    @endforeach

                    <small>

                        {{ $totalChildren }}

                        <span data-en="Children"
                              data-ar="الأطفال">

                            Children

                        </span>

                    </small>

                </div>

                <div class="points">

                    <span>&#9733;</span>

                    <div>

                        <b>{{ $totalPoints }}</b>

                        <small data-en="Total points"
                               data-ar="مجموع النقاط">

                            Total points

                        </small>

                    </div>

                </div>

            </div>


            <!-- Reward Stamps -->

            <div class="passport-page rewards-page">

                <h3>

                    <span data-en="Reward stamps"
                          data-ar="أختام المكافآت">

                        Reward stamps

                    </span>

                    <span class="reward-count">

                        {{ $totalRewards }}

                    </span>

                </h3>

                <div class="stamps">

                    @for($i = 0; $i < 6; $i++)

                        @if($i < $totalRewards)

                            <div class="stamp earned">

                                <span>&#9733;</span>

                                <small>CMJ Q</small>

                            </div>

                        @else

                            <div class="stamp empty"></div>

                        @endif

                    @endfor

                </div>

                <div class="reward-summary">

                    <div>

                        <b>{{ $earnedRewards }}</b>

                        <small data-en="Ready to collect"
                               data-ar="جاهزة للاستلام">

                            Ready to collect

                        </small>

                    </div>

                    <div>

                        <b>{{ $receivedRewards }}</b>

                        <small data-en="Collected"
                               data-ar="تم استلامها">

                            Collected

                        </small>

                    </div>

                </div>

                <div class="hero-actions">

                    <a href="{{ route('visitor.rewards.index') }}"
                       class="btn ghost sm"
                       data-en="My rewards"
                       data-ar="مكافآتي">

                        My rewards

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection
