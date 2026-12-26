@extends('layouts.visitor')

@section('title', 'Passport Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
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

<div class="vk-page vk-passport-show">

    @if(session('success'))
        <div data-cmj-popup="success" hidden>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div data-cmj-popup="error" hidden>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div data-cmj-popup="error" hidden>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="vk-body">

        {{-- Back Button --}}
        <a href="{{ route('visitor.passports.index') }}"
           class="vk-back"
           data-en="Back to Adventure Passports"
           data-ar="العودة إلى جوازات المغامرات">
            Back to Adventure Passports
        </a>

        {{-- Open booklet --}}
        <section class="vk-spread">

            {{-- Left page: identity --}}
            <div class="vk-spread-id">
                <span class="vk-booklet-kicker" data-en="Adventure Passport" data-ar="جواز مغامرات">Adventure Passport</span>
                <div class="vk-spread-photo" aria-hidden="true">
                    <span>{{ mb_substr($passport->name, 0, 1) }}</span>
                </div>
                <h1 data-en="{{ $passport->name }}'s Adventure Passport"
                    data-ar="جواز مغامرات {{ $passport->name }}">
                    {{ $passport->name }}'s Adventure Passport
                </h1>
                <p class="vk-script"
                   data-en="Learn, explore and earn rewards!"
                   data-ar="تعلّم واستكشف واحصل على المكافآت!">
                    Learn, explore and earn rewards!
                </p>

                {{-- Passport Statistics --}}
                <dl class="vk-id-grid">
                    <div>
                        <dt data-en="Age" data-ar="العمر">Age</dt>
                        <dd>{{ $passport->age }}</dd>
                    </div>
                    <div>
                        <dt data-en="Total Points" data-ar="إجمالي النقاط">Total Points</dt>
                        <dd>{{ $passport->total_points }}</dd>
                    </div>
                    <div>
                        <dt data-en="Current Level" data-ar="المستوى الحالي">Current Level</dt>
                        <dd>{{ $passport->current_level }}</dd>
                    </div>
                    <div>
                        <dt data-en="Earned Rewards" data-ar="المكافآت المكتسبة">Earned Rewards</dt>
                        <dd>{{ $passport->childRewards->count() }}</dd>
                    </div>
                </dl>

                <div class="vk-mrz" aria-hidden="true" dir="ltr">P&lt;CMJ&lt;{{ strtoupper(preg_replace('/[^A-Za-z]/', '', $passport->name)) ?: 'EXPLORER' }}&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;&lt;LV{{ $passport->current_level }}&lt;&lt;PTS{{ $passport->total_points }}</div>
            </div>

            {{-- Right page: Generate AI Challenge --}}
            <div class="vk-spread-lab">
                <img class="vk-spread-bg" src="{{ asset('landing/images/exhibits/light-optics.jpg') }}" alt="" aria-hidden="true">
                <div class="vk-spread-lab-in">
                    <span class="vk-spark" aria-hidden="true">✦</span>
                    <h2 data-en="AI Learning Challenge"
                        data-ar="تحدي التعلم بالذكاء الاصطناعي">
                        AI Learning Challenge
                    </h2>
                    <p data-en="Generate a fun educational question suitable for your child's age."
                       data-ar="أنشئ سؤالاً تعليمياً ممتعاً يناسب عمر طفلك.">
                        Generate a fun educational question suitable for your child's age.
                    </p>

                    <form action="{{ route('visitor.challenges.generate', $passport->id) }}"
                          method="POST"
                          class="vk-form vk-form--row">
                        @csrf

                        <label class="vk-field">
                            <span data-en="Challenge Language" data-ar="لغة التحدي">Challenge Language</span>
                            <select name="language" required>
                                <option value="en" data-en="English" data-ar="الإنجليزية">English</option>
                                <option value="ar" data-en="Arabic" data-ar="العربية">Arabic</option>
                            </select>
                        </label>

                        <button type="submit"
                                class="vk-btn vk-btn--sun"
                                data-en="Generate New Challenge"
                                data-ar="إنشاء تحدٍ جديد">
                            Generate New Challenge
                        </button>
                    </form>
                </div>
            </div>

        </section>

        {{-- Learning Challenges --}}
        <div class="vk-section-head">
            <h2 data-en="Learning Challenges" data-ar="التحديات التعليمية">Learning Challenges</h2>
        </div>

        <div class="vk-quizzes">

        @forelse($challenges as $challenge)

            @php
                $options = [
                    1 => $challenge->option_one,
                    2 => $challenge->option_two,
                    3 => $challenge->option_three,
                    4 => $challenge->option_four,
                ];
                $letters = [1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D'];
            @endphp

            <article class="vk-quiz {{ $challenge->child_answer === null ? 'is-open' : ($challenge->is_correct ? 'is-right' : 'is-wrong') }}"
                     data-challenge="{{ $challenge->id }}"
                     dir="auto">

                <span class="vk-quiz-cat" dir="auto">{{ $challenge->category }}</span>
                <h3 dir="auto">{{ $challenge->question }}</h3>

                @if($challenge->child_answer === null)

                    <form action="{{ route('visitor.challenges.answer', [
                        $passport->id,
                        $challenge->id
                    ]) }}" method="POST" data-answer-form="{{ $challenge->id }}">
                        @csrf

                        <div class="vk-options">
                            @foreach($options as $number => $option)
                                <label class="vk-option">
                                    <input type="radio"
                                           name="child_answer"
                                           value="{{ $number }}"
                                           required>
                                    <b aria-hidden="true">{{ $letters[$number] }}</b>
                                    <span dir="auto">{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>

                        <button type="submit"
                                class="vk-btn vk-btn--ink"
                                data-en="Submit Answer"
                                data-ar="إرسال الإجابة">
                            Submit Answer
                        </button>
                    </form>

                @else

                    <div class="vk-options vk-options--done">
                        @foreach($options as $number => $option)
                            <div class="vk-option {{ $number == $challenge->correct_answer ? 'is-correct' : '' }} {{ $number == $challenge->child_answer && ! $challenge->is_correct ? 'is-picked' : '' }}">
                                <b aria-hidden="true">{{ $letters[$number] }}</b>
                                <span dir="auto">{{ $option }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="vk-quiz-result">
                        @if($challenge->is_correct)
                            <h3 class="vk-verdict is-right"
                                data-en="Correct Answer!"
                                data-ar="إجابة صحيحة!">
                                Correct Answer!
                            </h3>
                        @else
                            <h3 class="vk-verdict"
                                data-en="Good Try!"
                                data-ar="محاولة جيدة!">
                                Good Try!
                            </h3>
                        @endif

                        <span class="vk-points">
                            +{{ $challenge->earned_points }}
                            <span data-en="Earned Points:" data-ar="النقاط المكتسبة:" class="vk-sr">Earned Points:</span>
                        </span>
                    </div>

                    <dl class="vk-rows vk-rows--soft">
                        <div>
                            <dt data-en="Your Answer:" data-ar="إجابتك:">Your Answer:</dt>
                            <dd dir="auto">{{ $options[$challenge->child_answer] }}</dd>
                        </div>
                        <div>
                            <dt data-en="Correct Answer:" data-ar="الإجابة الصحيحة:">Correct Answer:</dt>
                            <dd dir="auto">{{ $options[$challenge->correct_answer] }}</dd>
                        </div>
                    </dl>

                    <p class="vk-explain">
                        <strong data-en="Explanation:" data-ar="التفسير:">Explanation:</strong>
                        <span dir="auto">{{ $challenge->explanation }}</span>
                    </p>

                @endif

            </article>

        @empty

            <p class="vk-shelf-empty"
               data-en="No challenges yet. Generate your first challenge!"
               data-ar="لا توجد تحديات بعد. أنشئ تحديك الأول!">
                No challenges yet. Generate your first challenge!
            </p>

        @endforelse

        </div>

        {{-- Challenges Pagination --}}
        <div class="vk-pager">
            {{ $challenges->links('components.pagination.visitor') }}
        </div>

        {{-- Earned Rewards --}}
        <div class="vk-section-head">
            <h2 data-en="My Rewards" data-ar="مكافآتي">My Rewards</h2>
        </div>

        <div class="vk-medals">

            @forelse($passport->childRewards as $childReward)

                <article class="vk-medal" data-status="{{ $childReward->status }}">

                    @if($childReward->reward)

                        <div class="vk-medal-disc">
                            @if($childReward->reward->image)
                                <img src="{{ asset('storage/' . $childReward->reward->image) }}"
                                     alt="{{ $childReward->reward->name }}"
                                     data-label-en="{{ $childReward->reward->name }}"
                                     data-label-ar="{{ $rewardNames[$childReward->reward->name] ?? $childReward->reward->name }}">
                            @else
                                <span aria-hidden="true">★</span>
                            @endif
                        </div>

                        <h3 data-en="{{ $childReward->reward->name }}"
                            data-ar="{{ $rewardNames[$childReward->reward->name] ?? $childReward->reward->name }}">
                            {{ $childReward->reward->name }}
                        </h3>

                        <p class="vk-muted" dir="auto">{{ $childReward->reward->description }}</p>

                        <dl class="vk-tags">
                            <div>
                                <dt data-en="Level:" data-ar="المستوى:">Level:</dt>
                                <dd>{{ $childReward->reward->level }}</dd>
                            </div>
                            <div>
                                <dt data-en="Type:" data-ar="نوع المكافأة:">Type:</dt>
                                <dd data-en="{{ ucfirst($childReward->reward->reward_type) }}"
                                    data-ar="{{ $rewardTypes[$childReward->reward->reward_type] ?? $childReward->reward->reward_type }}">
                                    {{ ucfirst($childReward->reward->reward_type) }}
                                </dd>
                            </div>
                        </dl>

                    @else

                        <div class="vk-medal-disc"><span aria-hidden="true">?</span></div>
                        <h3 data-en="Reward unavailable" data-ar="المكافأة غير متاحة">Reward unavailable</h3>

                    @endif

                    <dl class="vk-tags">
                        <div>
                            <dt data-en="Points at earning:" data-ar="النقاط عند اكتساب المكافأة:">Points at earning:</dt>
                            <dd>{{ $childReward->earned_points }}</dd>
                        </div>
                    </dl>

                    <span class="vk-status" data-status="{{ $childReward->status }}">
                        <i aria-hidden="true"></i>
                        <span data-en="Status:" data-ar="الحالة:" class="vk-sr">Status:</span>
                        <span data-en="{{ ucfirst($childReward->status) }}"
                              data-ar="{{ $rewardStatuses[$childReward->status] ?? $childReward->status }}">
                            {{ ucfirst($childReward->status) }}
                        </span>
                    </span>

                </article>

            @empty

                <p class="vk-shelf-empty"
                   data-en="No rewards earned yet. Keep learning!"
                   data-ar="لم تحصل على مكافآت بعد. استمر في التعلم!">
                    No rewards earned yet. Keep learning!
                </p>

            @endforelse

        </div>

    </div>

</div>

<script src="{{ asset('js/masterpiece/confetti.js') }}" defer></script>

@endsection
