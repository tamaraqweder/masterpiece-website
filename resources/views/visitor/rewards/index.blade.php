
@extends('layouts.visitor')

@section('title', 'My Rewards')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/rewards.css') }}">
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

<div class="booking-container visitor-page rewards-page">

    <h1 data-en="My Rewards"
        data-ar="مكافآتي">

        My Rewards

    </h1>

    <p data-en="Explore your children's achievements and rewards. Points accumulate and are never spent."
       data-ar="اكتشف إنجازات أطفالك ومكافآتهم. تتراكم النقاط ولا يتم خصمها عند الحصول على المكافآت.">

        Explore your children's achievements and rewards.
        Points accumulate and are never spent.

    </p>


    {{-- Statistics --}}

    <div class="tickets-grid metric-grid">

        <div class="booking-card">

            <h3 data-en="Total Points"
                data-ar="إجمالي النقاط">

                Total Points

            </h3>

            <h2>{{ $totalPoints }}</h2>

        </div>

        <div class="booking-card">

            <h3 data-en="Total Rewards"
                data-ar="إجمالي المكافآت">

                Total Rewards

            </h3>

            <h2>{{ $totalRewards }}</h2>

        </div>

        <div class="booking-card">

            <h3 data-en="Ready to Collect"
                data-ar="جاهزة للاستلام">

                Ready to Collect

            </h3>

            <h2>{{ $earnedRewards }}</h2>

        </div>

        <div class="booking-card">

            <h3 data-en="Received Rewards"
                data-ar="المكافآت المستلمة">

                Received Rewards

            </h3>

            <h2>{{ $receivedRewards }}</h2>

        </div>

    </div>


    {{-- Children's Progress --}}

    <h2 data-en="Children's Progress"
        data-ar="تقدم الأطفال">

        Children's Progress

    </h2>

    <div class="tickets-grid">

        @forelse($passports as $passport)

            <div class="booking-card">

                <h3 dir="auto">
                    {{ $passport->name }}
                </h3>

                <p>

                    <span data-en="Age:"
                          data-ar="العمر:">

                        Age:

                    </span>

                    {{ $passport->age }}

                </p>

                <p>

                    <span data-en="Level:"
                          data-ar="المستوى:">

                        Level:

                    </span>

                    {{ $passport->current_level }}

                </p>

                <p>

                    <span data-en="Points:"
                          data-ar="النقاط:">

                        Points:

                    </span>

                    {{ $passport->total_points }}

                </p>

                @if($passport->next_reward)

                    <h4 data-en="Next Reward"
                        data-ar="المكافأة القادمة">

                        Next Reward

                    </h4>

                    <p data-en="{{ $passport->next_reward->name }}"
                       data-ar="{{ $rewardNames[$passport->next_reward->name] ?? $passport->next_reward->name }}">

                        {{ $passport->next_reward->name }}

                    </p>

                    <p>

                        <span data-en="Required Points:"
                              data-ar="النقاط المطلوبة:">

                            Required Points:

                        </span>

                        {{ $passport->next_reward->required_points }}

                    </p>

                    <progress
                        value="{{ $passport->total_points }}"
                        max="{{ $passport->next_reward->required_points }}">
                    </progress>

                    <p data-en="{{ $passport->remaining_points }} more points needed."
                       data-ar="تحتاج إلى {{ $passport->remaining_points }} نقطة إضافية.">

                        {{ $passport->remaining_points }}
                        more points needed.

                    </p>

                @else

                    <p data-en="No upcoming reward threshold."
                       data-ar="لا يوجد مستوى نقاط جديد للمكافآت حالياً.">

                        No upcoming reward threshold.

                    </p>

                @endif

                <a href="{{ route('visitor.passports.show', $passport->id) }}"
                   class="btn primary"
                   data-en="View Passport"
                   data-ar="عرض الجواز">

                    View Passport

                </a>

            </div>

        @empty

            <p data-en="No adventure passports yet."
               data-ar="لا توجد جوازات مغامرات بعد.">

                No adventure passports yet.

            </p>

            <a href="{{ route('visitor.passports.index') }}"
               class="btn primary"
               data-en="Create Passport"
               data-ar="إنشاء جواز مغامرات">

                Create Passport

            </a>

        @endforelse

    </div>


    {{-- Earned Rewards --}}

    <h2 data-en="My Rewards Collection"
        data-ar="مجموعة مكافآتي">

        My Rewards Collection

    </h2>

    <div class="tickets-grid">

        @forelse($childRewards as $childReward)

            @php

                $rewardName = $childReward->reward?->name
                    ?? 'Reward';

                $rewardType = $childReward->reward?->reward_type
                    ?? 'Unknown';

            @endphp

            <div class="booking-card">

                @if($childReward->reward?->image)

                    <img src="{{ asset('storage/' . $childReward->reward->image) }}"
                         alt="{{ $rewardName }}"
                         data-label-en="{{ $rewardName }}"
                         data-label-ar="{{ $rewardNames[$rewardName] ?? $rewardName }}"
                         style="width: 120px; height: 120px; object-fit: contain;">

                @endif

                <h3 data-en="{{ $rewardName }}"
                    data-ar="{{ $rewardNames[$rewardName] ?? $rewardName }}">

                    {{ $rewardName }}

                </h3>

                <p dir="auto">

                    {{ $childReward->reward?->description }}

                </p>

                <p>

                    <span data-en="Child:"
                          data-ar="الطفل:">

                        Child:

                    </span>

                    <span dir="auto">

                        {{ $childReward->childPassport?->name }}

                    </span>

                </p>

                <p>

                    <span data-en="Type:"
                          data-ar="نوع المكافأة:">

                        Type:

                    </span>

                    <span data-en="{{ ucfirst($rewardType) }}"
                          data-ar="{{ $rewardTypes[$rewardType] ?? $rewardType }}">

                        {{ ucfirst($rewardType) }}

                    </span>

                </p>

                <p data-en="Earned at: {{ $childReward->earned_points }} points"
                   data-ar="تم اكتسابها عند: {{ $childReward->earned_points }} نقطة">

                    Earned at: {{ $childReward->earned_points }} points

                </p>

                <p>

                    <span data-en="Date:"
                          data-ar="التاريخ:">

                        Date:

                    </span>

                    <span data-en="{{ $childReward->created_at->format('d M Y') }}"
                          data-ar="{{ $childReward->created_at->copy()->locale('ar')->translatedFormat('d F Y') }}">

                        {{ $childReward->created_at->format('d M Y') }}

                    </span>

                </p>

                @if($childReward->status === 'earned')

                    <strong style="color: var(--sun-ink);"
                            data-en="Earned"
                            data-ar="تم اكتسابها">

                        Earned

                    </strong>

                @elseif($childReward->status === 'received')

                    <strong class="status-text"
                            data-en="Received"
                            data-ar="تم استلامها">

                        Received

                    </strong>

                @endif

            </div>

        @empty

            <p data-en="No rewards earned yet. Complete AI challenges to earn points!"
               data-ar="لم تحصل على مكافآت بعد. أكمل تحديات الذكاء الاصطناعي لاكتساب النقاط!">

                No rewards earned yet. Complete AI challenges to earn points!

            </p>

        @endforelse

    </div>


    {{-- Pagination --}}

    <div class="pagination-container">

        {{ $childRewards->links('components.pagination.visitor') }}

    </div>

</div>

@endsection
