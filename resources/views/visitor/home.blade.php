@extends('layouts.visitor')

@section('title', 'Home')

@section('content')

<!-- Hero -->

<section class="hero wrap">

    <div class="hero-copy">

        <h1>
            <span data-en="Hi" data-ar="مرحبًا">Hi</span>
            {{ ucfirst($user->name) }},

            <span class="hero-title"
                  data-en="a world of discovery is waiting for you."
                  data-ar="عالم من الاكتشافات بانتظارك.">
                a world of discovery is waiting for you.
            </span>
        </h1>

        <p data-en="Play, learn and explore together. Pick a time, plan your visit and let the little ones collect stamps along the way."
           data-ar="العب وتعلم واستكشف معنا. اختر موعد زيارتك ودع أطفالك يجمعون الأختام خلال مغامراتهم.">
            Play, learn and explore together. Pick a time,
            plan your visit and let the little ones collect
            stamps along the way.
        </p>

        <div class="hero-actions">

            <a href="{{ route('visitor.booking.index') }}" class="btn primary"
               data-en="Book your visit" data-ar="احجز زيارتك">
                Book your visit
            </a>

            <a href="#passports" class="btn ghost"
               data-en="Open the passport" data-ar="افتح الجواز">
                Open the passport
            </a>

        </div>

    </div>

    <div class="hero-visual">

        <span class="hero-sun"></span>

        <img src="{{ asset('landing/images/museum.png') }}"
             alt="Children's Museum Jordan">

      

    </div>

</section>


<!-- Booking Section -->

<section class="visit wrap" id="my-bookings">

    <div class="visit-in">

        <div class="tk-side">

            <h2 class="section-title">

                <span class="section-icon">🎟️</span>

                <span data-en="Your next visit"
                      data-ar="زيارتك القادمة">
                    Your next visit
                </span>

            </h2>

            @if($upcomingBooking)

                <div class="tk">

                    <div class="tk-main">

                        <b class="tk-no">
                            {{ $upcomingBooking->booking_number }}
                        </b>

                        <p>
                            {{ \Carbon\Carbon::parse($upcomingBooking->start_at)->format('D, d M Y') }}
                        </p>

                        <p>
                            {{ \Carbon\Carbon::parse($upcomingBooking->start_at)->format('h:i A') }}
                            -
                            {{ \Carbon\Carbon::parse($upcomingBooking->end_at)->format('h:i A') }}
                        </p>

                    </div>

                    <div class="tk-stub">

                        <b>{{ $upcomingBooking->visitor_count }}</b>

                        <small data-en="Visitors" data-ar="الزوار">
                            Visitors
                        </small>

                    </div>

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
                       data-en="Plan your visit"
                       data-ar="خطط لزيارتك">
                        Plan your visit →
                    </a>

                </div>

            @endif

        </div>


        <!-- Available Slots -->

        <div class="sl-side" id="available-slots">

            <div class="sl-top">

                <h2 class="section-title">

                    <span class="section-icon">📅</span>

                    <span data-en="Choose a time"
                          data-ar="اختر موعدك">
                        Choose a time
                    </span>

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

                            <button type="button"
                                    class="day"
                                    data-slot="{{ $slot->id }}"
                                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">

                                <small>
                                    {{ \Carbon\Carbon::parse($slot->start_at)->format('D') }}
                                </small>

                                <b>
                                    {{ \Carbon\Carbon::parse($slot->start_at)->format('d') }}
                                </b>

                                <span>
                                    {{ \Carbon\Carbon::parse($slot->start_at)->format('M') }}
                                </span>

                            </button>

                        @endforeach

                    </div>

                    <div class="slot-details">

                        @foreach($availableSlots as $slot)

                            <div class="sl-detail"
                                 id="slot-{{ $slot->id }}"
                                 @if(!$loop->first) hidden @endif>

                                <b>
                                    {{ \Carbon\Carbon::parse($slot->start_at)->format('D, d M') }}
                                </b>

                                <p>
                                    {{ \Carbon\Carbon::parse($slot->start_at)->format('h:i A') }}
                                    -
                                    {{ \Carbon\Carbon::parse($slot->end_at)->format('h:i A') }}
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


<!-- Campaigns -->

<section class="campaigns wrap" id="campaigns">

    <div class="sec-h">

        <h2 class="section-title">

            <span class="section-icon">📣</span>

            <span data-en="What's happening at the museum"
                  data-ar="فعاليات المتحف">
                What's happening at the museum
            </span>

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
         alt="{{ $campaign->title }}">

</div>

                <div class="campaign-content">

                    <h3>{{ $campaign->title }}</h3>

                    <p>{{ $campaign->description }}</p>

                    <small>

                        @if($campaign->start_date)

                            {{ \Carbon\Carbon::parse($campaign->start_date)->format('d M Y') }}

                        @endif

                        @if($campaign->end_date)

                            — {{ \Carbon\Carbon::parse($campaign->end_date)->format('d M Y') }}

                        @endif

                    </small>

                </div>

            </article>

        @empty

            <div class="empty-state"
                 data-en="New adventures are coming soon."
                 data-ar="مغامرات جديدة قريبًا.">
                New adventures are coming soon.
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

                <svg viewBox="0 0 64 64" fill="none"
                     stroke="currentColor" stroke-width="2">

                    <circle cx="32" cy="32" r="25"/>
                    <ellipse cx="32" cy="32" rx="12" ry="25"/>
                    <path d="M7 32H57M12 18H52M12 46H52"/>

                </svg>

                <strong>Adventure Passport</strong>

            </div>

            <div class="passport-copy">

                <h2 data-en="The Adventure Passport"
                    data-ar="جواز المغامرات">
                    The Adventure Passport
                </h2>

                <p data-en="Little explorers, big achievements."
                   data-ar="مستكشفون صغار، إنجازات كبيرة.">
                    Little explorers, big achievements.
                </p>

                <div class="passport-rule">

                    <span>✓</span>

                    <small data-en="Points accumulate and are never spent."
                           data-ar="النقاط تتراكم ولا يتم خصمها.">
                        Points accumulate and are never spent.
                    </small>

                </div>

                <div class="passport-rule">

                    <span>✓</span>

                    <small data-en="Rewards are earned automatically."
                           data-ar="يتم اكتساب المكافآت تلقائيًا.">
                        Rewards are earned automatically.
                    </small>

                </div>

            </div>

        </div>


        <!-- Open Passport -->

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

                        <small data-en="Parent" data-ar="ولي الأمر">
                            Parent
                        </small>

                        <b>{{ $user->name }}</b>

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

                        <span data-en="Children" data-ar="الأطفال">
                            Children
                        </span>

                    </small>

                </div>

                <div class="points">

                    <span>★</span>

                    <div>

                        <b>{{ $totalPoints }}</b>

                        <small data-en="Total points"
                               data-ar="مجموع النقاط">
                            Total points
                        </small>

                    </div>

                </div>

            </div>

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
                                <span>★</span>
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

            </div>

        </div>

    </div>

</section>

@endsection