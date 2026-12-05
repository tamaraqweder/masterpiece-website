
@extends('layouts.visitor')

@section('title', 'Passport Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/passport.css') }}">
@endpush

@section('content')

<div class="booking-container visitor-page passport-page">

    <h1>{{ $passport->name }}'s Adventure Passport</h1>

    <p>Learn, explore and earn rewards!</p>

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
            <h3>Age</h3>
            <h2>{{ $passport->age }}</h2>
        </div>

        <div class="ticket-card">
            <h3>Total Points</h3>
            <h2>{{ $passport->total_points }}</h2>
        </div>

        <div class="ticket-card">
            <h3>Current Level</h3>
            <h2>{{ $passport->current_level }}</h2>
        </div>

        <div class="ticket-card">
            <h3>Earned Rewards</h3>
            <h2>{{ $passport->childRewards->count() }}</h2>
        </div>

    </div>

    {{-- Generate AI Challenge --}}

    <div class="booking-details">

        <h2>AI Learning Challenge</h2>

        <p>Generate a fun educational question suitable for your child's age.</p>

        <form action="{{ route('visitor.challenges.generate', $passport->id) }}"
              method="POST">

            @csrf

            <label>Challenge Language</label>

            <select name="language" required>
                <option value="en">English</option>
                <option value="ar">Arabic</option>
            </select>

            <button type="submit" class="btn primary">
                Generate New Challenge
            </button>

        </form>

    </div>

    {{-- Learning Challenges --}}

    <h2>Learning Challenges</h2>

    @forelse($challenges as $challenge)

        <div class="booking-details" dir="auto">

            <p>{{ $challenge->category }}</p>

            <h3>{{ $challenge->question }}</h3>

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

                                {{ $option }}

                            </label>

                        </div>

                    @endforeach

                    <button type="submit" class="btn primary">
                        Submit Answer
                    </button>

                </form>

            @else

                @if($challenge->is_correct)

                    <h3 class="status-text">
                        Correct Answer!
                    </h3>

                @else

                    <h3>Good Try!</h3>

                @endif

                <p>
                    <strong>Your Answer:</strong>
                    {{ $options[$challenge->child_answer] }}
                </p>

                <p>
                    <strong>Correct Answer:</strong>
                    {{ $options[$challenge->correct_answer] }}
                </p>

                <p>
                    <strong>Explanation:</strong>
                    {{ $challenge->explanation }}
                </p>

                <p>
                    <strong>Earned Points:</strong>
                    {{ $challenge->earned_points }}
                </p>

            @endif

        </div>

    @empty

        <p>No challenges yet. Generate your first challenge!</p>

    @endforelse

    <div class="pagination-container">
        {{ $challenges->links('components.pagination.visitor') }}
    </div>

    {{-- Earned Rewards --}}

    <h2>My Rewards</h2>

    <div class="tickets-grid">

        @forelse($passport->childRewards as $childReward)

            <div class="ticket-card">

                @if($childReward->reward)

                    @if($childReward->reward->image)

                        <img src="{{ asset('storage/' . $childReward->reward->image) }}"
                             alt="{{ $childReward->reward->name }}"
                             width="120">

                    @endif

                    <h3>{{ $childReward->reward->name }}</h3>

                    <p>{{ $childReward->reward->description }}</p>

                    <p>
                        Level: {{ $childReward->reward->level }}
                    </p>

                    <p>
                        Type: {{ ucfirst($childReward->reward->reward_type) }}
                    </p>

                @else

                    <h3>Reward unavailable</h3>

                @endif

                <p>
                    Points at earning: {{ $childReward->earned_points }}
                </p>

                <p>
                    Status: {{ ucfirst($childReward->status) }}
                </p>

            </div>

        @empty

            <p>No rewards earned yet. Keep learning!</p>

        @endforelse

    </div>

    <a href="{{ route('visitor.passports.index') }}"
       class="booking-back">
        â† Back to Passports
    </a>

</div>

@endsection

