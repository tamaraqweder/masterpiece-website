@extends('layouts.visitor')

@section('title', 'My Rewards')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
@endpush

@section('content')

@php
    $rewardNames = [
        'Little Explorer Badge' => 'شارة المستكشف الصغير',
        '5% Ticket Discount' => 'خصم 5% على التذاكر',
        'Science Hero Badge' => 'شارة بطل العلوم',
        '10% Ticket Discount' => 'خصم 10% على التذاكر',
        'Digital Achievement Certificate' => 'شهادة إنجاز رقمية',
        '20% Ticket Discount' => 'خصم 20% على التذاكر',
        'Museum Champion Badge' => 'شارة بطل المتحف',
        'Free Child Admission' => 'دخول مجاني للطفل',
        'Reward' => 'مكافأة',
    ];

    $rewardTypes = [
        'digital' => 'رقمية',
        'physical' => 'مادية',
        'Unknown' => 'غير معروف',
    ];
@endphp

<div class="vk-page vk-rewards">

    @include('visitor.partials.hero', [
        'tone' => 'mint',
        'art' => 'star',
        'photo' => 'exhibits/biodiversity.jpg',
        'script' => ['Little wins, big smiles', 'إنجازات صغيرة، فرحة كبيرة'],
        'title' => ['My Rewards', 'مكافآتي'],
        'lead' => ["Explore your children's achievements and rewards. Points accumulate and are never spent.", 'اكتشف إنجازات أطفالك ومكافآتهم. تتراكم النقاط ولا يتم خصمها عند الحصول على المكافآت.'],
        'stats' => [
            ['Total Points', 'إجمالي النقاط', $totalPoints],
            ['Total Rewards', 'إجمالي المكافآت', $totalRewards],
            ['Ready to Collect', 'جاهزة للاستلام', $earnedRewards],
            ['Received Rewards', 'المكافآت المستلمة', $receivedRewards],
        ],
    ])

    <div class="vk-body">

        {{-- Children's Progress --}}
        <div class="vk-section-head">
            <h2 data-en="Children's Progress" data-ar="تقدم الأطفال">Children's Progress</h2>
        </div>

        <div class="vk-trails">

            @forelse($passports as $passport)

                <article class="vk-trail">

                    <div class="vk-trail-who">
                        <span class="vk-avatar" aria-hidden="true">{{ mb_substr($passport->name, 0, 1) }}</span>
                        <div>
                            <h3 dir="auto">{{ $passport->name }}</h3>
                            <p class="vk-trail-meta">
                                <span><span data-en="Age:" data-ar="العمر:">Age:</span> {{ $passport->age }}</span>
                                <span><span data-en="Level:" data-ar="المستوى:">Level:</span> {{ $passport->current_level }}</span>
                            </p>
                        </div>
                        <div class="vk-trail-points">
                            <b>{{ $passport->total_points }}</b>
                            <span data-en="Points:" data-ar="النقاط:">Points:</span>
                        </div>
                    </div>

                    @if($passport->next_reward)

                        <div class="vk-trail-next">
                            <div class="vk-trail-label">
                                <span data-en="Next Reward" data-ar="المكافأة القادمة">Next Reward</span>
                                <strong data-en="{{ $passport->next_reward->name }}"
                                        data-ar="{{ $rewardNames[$passport->next_reward->name] ?? $passport->next_reward->name }}">
                                    {{ $passport->next_reward->name }}
                                </strong>
                            </div>

                            <div class="vk-track">
                                <progress
                                    value="{{ $passport->total_points }}"
                                    max="{{ $passport->next_reward->required_points }}">
                                </progress>
                                <span class="vk-track-goal" aria-hidden="true">★</span>
                            </div>

                            <div class="vk-trail-foot">
                                <span>
                                    <span data-en="Required Points:" data-ar="النقاط المطلوبة:">Required Points:</span>
                                    {{ $passport->next_reward->required_points }}
                                </span>
                                <span data-en="{{ $passport->remaining_points }} more points needed."
                                      data-ar="تحتاج إلى {{ $passport->remaining_points }} نقطة إضافية.">
                                    {{ $passport->remaining_points }} more points needed.
                                </span>
                            </div>
                        </div>

                    @else

                        <p class="vk-muted"
                           data-en="No upcoming reward threshold."
                           data-ar="لا يوجد مستوى نقاط جديد للمكافآت حالياً.">
                            No upcoming reward threshold.
                        </p>

                    @endif

                    <a href="{{ route('visitor.passports.show', $passport->id) }}"
                       class="vk-eye"
                       title="View Passport" aria-label="View Passport"
                       data-title-en="View Passport" data-title-ar="عرض الجواز"
                       data-label-en="View Passport" data-label-ar="عرض الجواز">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>

                </article>

            @empty

                <div class="vk-empty">
                    <img src="{{ asset('landing/images/exhibits/secret-garden.jpg') }}" alt="" aria-hidden="true">
                    <p data-en="No adventure passports yet."
                       data-ar="لا توجد جوازات مغامرات بعد.">
                        No adventure passports yet.
                    </p>
                    <a href="{{ route('visitor.passports.index') }}"
                       class="vk-btn vk-btn--ink"
                       data-en="Create Passport"
                       data-ar="إنشاء جواز مغامرات">
                        Create Passport
                    </a>
                </div>

            @endforelse

        </div>

        {{-- Earned Rewards --}}
        <div class="vk-section-head">
            <h2 data-en="My Rewards Collection" data-ar="مجموعة مكافآتي">My Rewards Collection</h2>
        </div>

        <div class="vk-medals">

            @forelse($childRewards as $childReward)

                @php
                    $rewardName = $childReward->reward?->name ?? 'Reward';
                    $rewardType = $childReward->reward?->reward_type ?? 'Unknown';
                @endphp

                <article class="vk-medal" data-status="{{ $childReward->status }}">

                    <div class="vk-medal-disc">
                        @if($childReward->reward?->image)
                            <img src="{{ asset('storage/' . $childReward->reward->image) }}"
                                 alt="{{ $rewardName }}"
                                 data-label-en="{{ $rewardName }}"
                                 data-label-ar="{{ $rewardNames[$rewardName] ?? $rewardName }}">
                        @else
                            <span aria-hidden="true">★</span>
                        @endif
                    </div>

                    <h3 data-en="{{ $rewardName }}"
                        data-ar="{{ $rewardNames[$rewardName] ?? $rewardName }}">
                        {{ $rewardName }}
                    </h3>

                    <p class="vk-muted" dir="auto">{{ $childReward->reward?->description }}</p>

                    <dl class="vk-tags">
                        <div>
                            <dt data-en="Child:" data-ar="الطفل:">Child:</dt>
                            <dd dir="auto">{{ $childReward->childPassport?->name }}</dd>
                        </div>
                        <div>
                            <dt data-en="Type:" data-ar="نوع المكافأة:">Type:</dt>
                            <dd data-en="{{ ucfirst($rewardType) }}"
                                data-ar="{{ $rewardTypes[$rewardType] ?? $rewardType }}">
                                {{ ucfirst($rewardType) }}
                            </dd>
                        </div>
                        <div>
                            <dt data-en="Date:" data-ar="التاريخ:">Date:</dt>
                            <dd data-en="{{ $childReward->created_at->format('d M Y') }}"
                                data-ar="{{ $childReward->created_at->copy()->locale('ar')->translatedFormat('d F Y') }}">
                                {{ $childReward->created_at->format('d M Y') }}
                            </dd>
                        </div>
                    </dl>

                    <p class="vk-medal-pts"
                       data-en="Earned at: {{ $childReward->earned_points }} points"
                       data-ar="تم اكتسابها عند: {{ $childReward->earned_points }} نقطة">
                        Earned at: {{ $childReward->earned_points }} points
                    </p>

                    @if($childReward->status === 'earned')
                        <span class="vk-status" data-status="earned">
                            <i aria-hidden="true"></i>
                            <span data-en="Earned" data-ar="تم اكتسابها">Earned</span>
                        </span>
                    @elseif($childReward->status === 'received')
                        <span class="vk-status" data-status="received">
                            <i aria-hidden="true"></i>
                            <span data-en="Received" data-ar="تم استلامها">Received</span>
                        </span>
                    @endif

                </article>

            @empty

                <p class="vk-shelf-empty"
                   data-en="No rewards earned yet. Complete AI challenges to earn points!"
                   data-ar="لم تحصل على مكافآت بعد. أكمل تحديات الذكاء الاصطناعي لاكتساب النقاط!">
                    No rewards earned yet. Complete AI challenges to earn points!
                </p>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="vk-pager">
            {{ $childRewards->links('components.pagination.visitor') }}
        </div>

    </div>

</div>

@endsection
