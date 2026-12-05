
@extends('layouts.visitor')

@section('title', 'My Rewards')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/rewards.css') }}">
@endpush

@section('content')

<div class="booking-container visitor-page rewards-page">

    <h1>My Rewards</h1>

    <p>
        Explore your children's achievements and rewards.
        Points accumulate and are never spent.
    </p>

    {{-- Statistics --}}

    <div class="tickets-grid metric-grid">

        <div class="booking-card">
            <h3>Total Points</h3>
            <h2>{{ $totalPoints }}</h2>
        </div>

        <div class="booking-card">
            <h3>Total Rewards</h3>
            <h2>{{ $totalRewards }}</h2>
        </div>

        <div class="booking-card">
            <h3>Ready to Collect</h3>
            <h2>{{ $earnedRewards }}</h2>
        </div>

        <div class="booking-card">
            <h3>Received Rewards</h3>
            <h2>{{ $receivedRewards }}</h2>
        </div>

    </div>

    {{-- Children's Progress --}}

    <h2>Children's Progress</h2>

    <div class="tickets-grid">

        @forelse($passports as $passport)

            <div class="booking-card">

                <h3>{{ $passport->name }}</h3>

                <p>Age: {{ $passport->age }}</p>

                <p>Level: {{ $passport->current_level }}</p>

                <p>Points: {{ $passport->total_points }}</p>

                @if($passport->next_reward)

                    <h4>Next Reward</h4>

                    <p>{{ $passport->next_reward->name }}</p>

                    <p>
                        Required Points:
                        {{ $passport->next_reward->required_points }}
                    </p>

                    <progress
                        value="{{ $passport->total_points }}"
                        max="{{ $passport->next_reward->required_points }}">
                    </progress>

                    <p>
                        {{ $passport->remaining_points }}
                        more points needed.
                    </p>

                @else

                    <p>No upcoming reward threshold.</p>

                @endif

                <a href="{{ route('visitor.passports.show', $passport->id) }}"
                   class="btn primary">
                    View Passport
                </a>

            </div>

        @empty

            <p>No adventure passports yet.</p>

            <a href="{{ route('visitor.passports.index') }}"
               class="btn primary">
                Create Passport
            </a>

        @endforelse

    </div>

    {{-- Earned Rewards --}}

    <h2>My Rewards Collection</h2>

    <div class="tickets-grid">

        @forelse($childRewards as $childReward)

            <div class="booking-card">

                @if($childReward->reward?->image)

                    <img src="{{ asset('storage/' . $childReward->reward->image) }}"
                         alt="{{ $childReward->reward->name }}"
                         style="width: 120px; height: 120px; object-fit: contain;">

                @endif

                <h3>
                    {{ $childReward->reward?->name ?? 'Reward' }}
                </h3>

                <p>{{ $childReward->reward?->description }}</p>

                <p>
                    Child: {{ $childReward->childPassport?->name }}
                </p>

                <p>
                    Type: {{ ucfirst($childReward->reward?->reward_type ?? 'Unknown') }}
                </p>

                <p>
                    Earned at: {{ $childReward->earned_points }} points
                </p>

                <p>
                    Date: {{ $childReward->created_at->format('d M Y') }}
                </p>

                @if($childReward->status === 'earned')

                    <strong style="color: var(--sun-ink);">
                        Earned
                    </strong>

                @elseif($childReward->status === 'received')

                    <strong class="status-text">
                        Received
                    </strong>

                @endif

            </div>

        @empty

            <p>No rewards earned yet. Complete AI challenges to earn points!</p>

        @endforelse

    </div>

    <div class="pagination-container">
        {{ $childRewards->links('components.pagination.visitor') }}
    </div>

</div>

@endsection

