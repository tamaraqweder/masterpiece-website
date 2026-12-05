
@extends('layouts.visitor')

@section('title', 'Passport Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/passport.css') }}">
@endpush

@section('content')

@php

    $rewardTypes = [
        'digital' => 'رقمية',
        'physical' => 'مادية',
    ];

    $rewardStatuses = [
        'earned' => 'تم اكتسابها',
        'received' => 'تم استلامها',
    ];

    $rewardNames = [
        'Little Explorer Badge' => 'شارة المستكشف الصغير',
        '5% Ticket Discount' => 'خصم 5% على التذاكر',
        'Science Hero Badge' => 'شارة بطل العلوم',
        '10% Ticket Discount' => 'خصم 10% على التذاكر',
        'Digital Achievement Certificate' => 'شهادة إنجاز رقمية',
        '20% Ticket Discount' => 'خصم 20% على التذاكر',
        'Museum Champion Badge' => 'شارة بطل المتحف',
        'Free Child Admission' => 'دخول مجاني للطفل',
    ];

@endphp

<div class="booking-container visitor-page passport-page">

    <h1 data-en="{{ $passport->name }}'s Adventure Passport"
        data-ar="جواز مغامرات {{ $passport->name }}">

        {{ $passport->name }}'s Adventure Passport

    </h1>

    <p data-en="Learn, explore and earn rewards!"
       data-ar="تعلّم واستكشف واحصل على المكافآت!">

        Learn, explore and earn rewards!

    </p>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif


    {{-- Passport Statistics --}}

    <div class="tickets-grid metric-grid">

        <div class="ticket-card">

            <h3 data-en="Age"
                data-ar="العمر">
                Age
            </h3>

            <h2>{{ $passport->age }}</h2>

        </div>

        <div class="ticket-card">

            <h3 data-en="Total Points"
                data-ar="إجمالي النقاط">
                Total Points
            </h3>

            <h2>{{ $passport->total_points }}</h2>

        </div>

        <div class="ticket-card">

            <h3 data-en="Current Level"
                data-ar="المستوى الحالي">
                Current Level
            </h3>

            <h2>{{ $passport->current_level }}</h2>

        </div>

        <div class="ticket-card">

            <h3 data-en="Earned Rewards"
                data-ar="المكافآت المكتسبة">
                Earned Rewards
            </h3>

            <h2>{{ $passport->childRewards->count() }}</h2>

        </div>

    </div>


    {{-- Generate AI Challenge --}}

    <div class="booking-details">

        <h2 data-en="AI Learning Challenge"
            data-ar="تحدي التعلم بالذكاء الاصطناعي">

            AI Learning Challenge

        </h2>

        <p data-en="Generate a fun educational question suitable for your child's age."
           data-ar="أنشئ سؤالاً تعليمياً ممتعاً يناسب عمر طفلك.">

            Generate a fun educational question suitable for your child's age.

        </p>

        <form action="{{ route('visitor.challenges.generate', $passport->id) }}"
              method="POST">

            @csrf

            <label data-en="Challenge Language"
                   data-ar="لغة التحدي">

                Challenge Language

            </label>

            <select name="language" required>

                <option value="en"
                        data-en="English"
                        data-ar="الإنجليزية">
                    English
                </option>

                <option value="ar"
                        data-en="Arabic"
                        data-ar="العربية">
                    Arabic
                </option>

            </select>

            <button type="submit"
                    class="btn primary"
                    data-en="Generate New Challenge"
                    data-ar="إنشاء تحدٍ جديد">

                Generate New Challenge

            </button>

        </form>

    </div>


    {{-- Learning Challenges --}}

    <h2 data-en="Learning Challenges"
        data-ar="التحديات التعليمية">

        Learning Challenges

    </h2>

    @forelse($challenges as $challenge)

        <div class="booking-details" dir="auto">

            <p dir="auto">
                {{ $challenge->category }}
            </p>

            <h3 dir="auto">
                {{ $challenge->question }}
            </h3>

            @php

                $options = [
                    1 => $challenge->option_one,
                    2 => $challenge->option_two,
                    3 => $challenge->option_three,
                    4 => $challenge->option_four,
                ];

            @endphp

            @if($challenge->child_answer === null)

                <form action="{{ route('visitor.challenges.answer', [
                    $passport->id,
                    $challenge->id
                ]) }}" method="POST">

                    @csrf

                    @foreach($options as $number => $option)

                        <div>

                            <label>

                                <input type="radio"
                                       name="child_answer"
                                       value="{{ $number }}"
                                       required>

                                <span dir="auto">
                                    {{ $option }}
                                </span>

                            </label>

                        </div>

                    @endforeach

                    <button type="submit"
                            class="btn primary"
                            data-en="Submit Answer"
                            data-ar="إرسال الإجابة">

                        Submit Answer

                    </button>

                </form>

            @else

                @if($challenge->is_correct)

                    <h3 class="status-text"
                        data-en="Correct Answer!"
                        data-ar="إجابة صحيحة!">

                        Correct Answer!

                    </h3>

                @else

                    <h3 data-en="Good Try!"
                        data-ar="محاولة جيدة!">

                        Good Try!

                    </h3>

                @endif

                <p>

                    <strong data-en="Your Answer:"
                            data-ar="إجابتك:">

                        Your Answer:

                    </strong>

                    <span dir="auto">
                        {{ $options[$challenge->child_answer] }}
                    </span>

                </p>

                <p>

                    <strong data-en="Correct Answer:"
                            data-ar="الإجابة الصحيحة:">

                        Correct Answer:

                    </strong>

                    <span dir="auto">
                        {{ $options[$challenge->correct_answer] }}
                    </span>

                </p>

                <p>

                    <strong data-en="Explanation:"
                            data-ar="التفسير:">

                        Explanation:

                    </strong>

                    <span dir="auto">
                        {{ $challenge->explanation }}
                    </span>

                </p>

                <p>

                    <strong data-en="Earned Points:"
                            data-ar="النقاط المكتسبة:">

                        Earned Points:

                    </strong>

                    {{ $challenge->earned_points }}

                </p>

            @endif

        </div>

    @empty

        <p data-en="No challenges yet. Generate your first challenge!"
           data-ar="لا توجد تحديات بعد. أنشئ تحديك الأول!">

            No challenges yet. Generate your first challenge!

        </p>

    @endforelse


    {{-- Challenges Pagination --}}

    <div class="pagination-container">

        {{ $challenges->links('components.pagination.visitor') }}

    </div>


    {{-- Earned Rewards --}}

    <h2 data-en="My Rewards"
        data-ar="مكافآتي">

        My Rewards

    </h2>

    <div class="tickets-grid">

        @forelse($passport->childRewards as $childReward)

            <div class="ticket-card">

                @if($childReward->reward)

                    @if($childReward->reward->image)

                        <img src="{{ asset('storage/' . $childReward->reward->image) }}"
                             alt="{{ $childReward->reward->name }}"
                             data-label-en="{{ $childReward->reward->name }}"
                             data-label-ar="{{ $rewardNames[$childReward->reward->name] ?? $childReward->reward->name }}"
                             width="120">

                    @endif

                    <h3 data-en="{{ $childReward->reward->name }}"
                        data-ar="{{ $rewardNames[$childReward->reward->name] ?? $childReward->reward->name }}">

                        {{ $childReward->reward->name }}

                    </h3>

                    <p dir="auto">
                        {{ $childReward->reward->description }}
                    </p>

                    <p>

                        <span data-en="Level:"
                              data-ar="المستوى:">

                            Level:

                        </span>

                        {{ $childReward->reward->level }}

                    </p>

                    <p>

                        <span data-en="Type:"
                              data-ar="نوع المكافأة:">

                            Type:

                        </span>

                        <span data-en="{{ ucfirst($childReward->reward->reward_type) }}"
                              data-ar="{{ $rewardTypes[$childReward->reward->reward_type] ?? $childReward->reward->reward_type }}">

                            {{ ucfirst($childReward->reward->reward_type) }}

                        </span>

                    </p>

                @else

                    <h3 data-en="Reward unavailable"
                        data-ar="المكافأة غير متاحة">

                        Reward unavailable

                    </h3>

                @endif

                <p>

                    <span data-en="Points at earning:"
                          data-ar="النقاط عند اكتساب المكافأة:">

                        Points at earning:

                    </span>

                    {{ $childReward->earned_points }}

                </p>

                <p>

                    <span data-en="Status:"
                          data-ar="الحالة:">

                        Status:

                    </span>

                    <span data-en="{{ ucfirst($childReward->status) }}"
                          data-ar="{{ $rewardStatuses[$childReward->status] ?? $childReward->status }}">

                        {{ ucfirst($childReward->status) }}

                    </span>

                </p>

            </div>

        @empty

            <p data-en="No rewards earned yet. Keep learning!"
               data-ar="لم تحصل على مكافآت بعد. استمر في التعلم!">

                No rewards earned yet. Keep learning!

            </p>

        @endforelse

    </div>


    {{-- Back Button --}}

    <a href="{{ route('visitor.passports.index') }}"
       class="booking-back"
       data-en="Back to Adventure Passports"
       data-ar="العودة إلى جوازات المغامرات">

        Back to Adventure Passports

    </a>

</div>

@endsection
