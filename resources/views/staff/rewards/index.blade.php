@extends('layouts.staff')

@section('title', 'Reward Redemption')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/staff/rewards.css') }}">
@endpush

@section('content')

<div class="page-heading">

    <div>
        <span class="eyebrow">STAFF PORTAL</span>
        <h1>Reward Redemption</h1>
        <p>Find children and manage their earned rewards.</p>
    </div>

</div>


{{-- Search Section --}}

<section class="reward-search">

    <div class="search-icon">🎁</div>

    <h2>Make their adventure rewarding!</h2>

    <p>
        Search for a child or parent to discover earned rewards.
    </p>

    <form action="{{ route('staff.rewards.search') }}"
          method="GET"
          class="reward-search-form">

        <input type="text"
               name="search"
               value="{{ $search ?? old('search') }}"
               placeholder="Enter child or parent name..."
               required>

        <button type="submit">
            Search
        </button>

    </form>

    @error('search')
        <p class="search-error">{{ $message }}</p>
    @enderror

</section>


{{-- Search Results --}}

@isset($children)

    <div class="results-heading">

        <h2>Search Results</h2>

        <span>{{ $children->total() }} Children Found</span>

    </div>

    @forelse($children as $child)

        @php

            $availableRewards = $child->childRewards
                ->filter(function ($item) {
                    return $item->status === 'earned'
                        && $item->reward?->reward_type === 'physical';
                });

            $digitalRewards = $child->childRewards
                ->filter(function ($item) {
                    return $item->reward?->reward_type === 'digital';
                });

            $receivedRewards = $child->childRewards
                ->filter(function ($item) {
                    return $item->status === 'received'
                        && $item->reward?->reward_type === 'physical';
                });

        @endphp


        <article class="child-card">

            {{-- Child Profile --}}

            <div class="child-profile">

                <div class="child-avatar">
                    {{ mb_strtoupper(mb_substr($child->name, 0, 1)) }}
                </div>

                <div class="child-info">

                    <h2>{{ $child->name }}</h2>

                    <p>
                        Parent: {{ $child->parent?->name ?? 'Unavailable' }}
                    </p>

                    <p>
                        Age: {{ $child->age }} Years
                    </p>

                    <span class="passport-label">
                        Adventure Passport #{{ $child->id }}
                    </span>

                </div>

                <div class="child-points">

                    <span>Total Points</span>

                    <strong>{{ $child->total_points }}</strong>

                    <small>Level {{ $child->current_level }}</small>

                </div>

            </div>


            {{-- Available Rewards --}}

            <section class="reward-section">

                <div class="reward-section-title">

                    <h3>🎁 Available for Redemption</h3>

                    <span>{{ $availableRewards->count() }}</span>

                </div>

                <div class="reward-grid">

                    @forelse($availableRewards as $item)

                        <div class="reward-card physical-reward">

                            <div class="reward-illustration">
                                🎟️
                            </div>

                            <span class="reward-label">
                                Ready to redeem
                            </span>

                            <h3>{{ $item->reward->name }}</h3>

                            <p>
                                {{ $item->reward->description }}
                            </p>

                            <div class="reward-milestone">

                                {{ $item->reward->required_points }}
                                Points Milestone

                            </div>

                            <button class="redeem-button"
                                    type="button"
                                    disabled>

                                Redeem Reward

                            </button>

                        </div>

                    @empty

                        <div class="reward-empty">
                            No rewards available for redemption.
                        </div>

                    @endforelse

                </div>

            </section>


            {{-- Digital Achievements --}}

            <section class="reward-section">

                <div class="reward-section-title">

                    <h3>🏆 Digital Achievements</h3>

                    <span>{{ $digitalRewards->count() }}</span>

                </div>

                <div class="reward-grid">

                    @forelse($digitalRewards as $item)

                        <div class="reward-card digital-reward">

                            <div class="reward-illustration">
                                🏅
                            </div>

                            <h3>{{ $item->reward->name }}</h3>

                            <p>
                                {{ $item->reward->description }}
                            </p>

                            <div class="reward-milestone">

                                {{ $item->reward->required_points }}
                                Points Milestone

                            </div>

                            <span class="digital-label">
                                Digital Achievement
                            </span>

                        </div>

                    @empty

                        <div class="reward-empty">
                            No digital achievements yet.
                        </div>

                    @endforelse

                </div>

            </section>


            {{-- Redemption History --}}

            <details class="redemption-history">

                <summary>

                    Redemption History
                    ({{ $receivedRewards->count() }})

                </summary>

                <div class="history-list">

                    @forelse($receivedRewards as $item)

                        <div class="history-item">

                            <div>

                                <strong>
                                    {{ $item->reward->name }}
                                </strong>

                                <p>
                                    {{ $item->reward->required_points }}
                                    Points Milestone
                                </p>

                            </div>

                            <span class="received-label">
                                Received
                            </span>

                        </div>

                    @empty

                        <p class="reward-empty">
                            No previously received physical rewards.
                        </p>

                    @endforelse

                </div>

            </details>

        </article>

    @empty

        <div class="reward-welcome">

            <div class="welcome-icon">🔍</div>

            <h2>No children found</h2>

            <p>
                Try searching with a different child or parent name.
            </p>

        </div>

    @endforelse


    <div class="pagination-container">

        {{ $children->links('components.pagination.visitor') }}

    </div>

@else

    {{-- Initial Page --}}

    <div class="reward-welcome">

        <div class="welcome-icon">🎁</div>

        <h2>Ready to celebrate an achievement?</h2>

        <p>
            Search for a child to view their adventure passport,
            earned rewards and redemption history.
        </p>

        <div class="redemption-steps">

            <div>
                <span>1</span>
                <strong>Find Child</strong>
            </div>

            <div>
                <span>2</span>
                <strong>View Rewards</strong>
            </div>

            <div>
                <span>3</span>
                <strong>Redeem Reward</strong>
            </div>

        </div>

    </div>

@endisset

@endsection