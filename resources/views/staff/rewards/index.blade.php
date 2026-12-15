
@extends('layouts.staff')

@section('title', __('staff.reward_redemption'))

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/staff/rewards.css') }}">
@endpush

@section('content')

<div class="redemption-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">{{ __('staff.portal') }}</span>
            <h1>{{ __('staff.reward_redemption') }}</h1>
            <p>{{ __('staff.find_explorer') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div data-cmj-popup="success" hidden>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div data-cmj-popup="error" hidden>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Search --}}

    <section class="reward-search">

        <div class="search-content">

            <h2>{{ __('staff.find_child') }}</h2>

            <p>{{ __('staff.search_child_parent') }}</p>

            <form action="{{ route('staff.rewards.search') }}"
                  method="GET"
                  class="reward-search-form">

                <div class="search-input">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8">

                        <circle cx="10.5" cy="10.5" r="6.5"/>
                        <path d="M16 16l5 5"/>

                    </svg>

                    <input type="text"
                           name="search"
                           aria-label="{{ __('staff.child_or_parent_name') }}"
                           placeholder="{{ __('staff.enter_child_parent_name') }}"
                           value="{{ $search ?? '' }}"
                           required>

                </div>

                <button type="submit">
                    {{ __('staff.search') }}
                </button>

            </form>

        </div>

        <div class="search-art">

            <svg viewBox="0 0 180 130">

                <circle cx="90" cy="65"
                        r="56" fill="#fff0c4"/>

                <g transform="rotate(-12 75 65)">

                    <rect x="35" y="18"
                          width="80" height="95"
                          rx="8" fill="#20354b"/>

                    <rect x="43" y="26"
                          width="64" height="79"
                          rx="4" fill="none"
                          stroke="#ffda76"/>

                    <circle cx="75" cy="53"
                            r="17" fill="none"
                            stroke="#ffda76"/>

                    <path d="M75 36 L80 48 L92 53 L80 58
                             L75 70 L70 58 L58 53 L70 48Z"
                          fill="#ffda76"/>

                    <text x="75" y="87"
                          text-anchor="middle"
                          font-size="8"
                          fill="#ffda76">
                        ADVENTURE
                    </text>

                </g>

                <g transform="rotate(12 132 90)">

                    <rect x="98" y="68"
                          width="65" height="40"
                          rx="5" fill="#dcefff"
                          stroke="#20354b"
                          stroke-width="2"/>

                    <path d="M145 70 V106"
                          stroke="#20354b"
                          stroke-dasharray="3 3"/>

                    <path d="M108 81 H135 M108 90 H129"
                          stroke="#20354b"
                          stroke-width="2"/>

                </g>

            </svg>

        </div>

    </section>

    @isset($children)

        <div class="results-heading">

            {{ $children->total() }}

            {{ $children->total() === 1
                ? __('staff.child_found')
                : __('staff.children_found') }}

            <a href="{{ route('staff.rewards.index') }}">
                {{ __('staff.clear_search') }}
            </a>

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

            <article class="explorer-panel">

                {{-- Adventure Passport --}}

                <div class="adventure-passport">

                    <div class="passport-identity">

                        <div class="passport-icon">

                            <svg viewBox="0 0 48 48">

                                <circle cx="24" cy="24" r="19"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"/>

                                <path d="M24 8 L29 19 L40 24
                                         L29 29 L24 40 L19 29
                                         L8 24 L19 19Z"
                                      fill="currentColor"/>

                            </svg>

                        </div>

                        <div>

                            <span class="passport-caption">
                                {{ __('staff.adventure_passport') }}
                                #{{ str_pad($child->id, 3, '0', STR_PAD_LEFT) }}
                            </span>

                            <h2>{{ $child->name }}</h2>

                            <p>
                                {{ __('staff.parent') }}:
                                {{ $child->parent?->name ?? __('staff.unavailable') }}

                                ·

                                {{ __('staff.age') }}:
                                {{ $child->age }}
                                {{ __('staff.years') }}
                            </p>

                        </div>

                    </div>

                    <div class="passport-stats">

                        <div class="points-box">

                            <span>{{ __('staff.total_points') }}</span>

                            <strong>{{ $child->total_points }}</strong>

                        </div>

                        <div class="level-box">

                            <span>{{ __('staff.current_level') }}</span>

                            <strong>
                                {{ str_pad($child->current_level, 2, '0', STR_PAD_LEFT) }}
                            </strong>

                        </div>

                    </div>

                </div>

                {{-- Available Rewards --}}

                <section class="reward-section">

                    <div class="reward-heading">

                        <h2>{{ __('staff.available_rewards') }}</h2>

                        <span>
                            {{ $availableRewards->count() }}
                            {{ __('staff.ready_to_redeem') }}
                        </span>

                    </div>

                    @forelse($availableRewards as $item)

                        <div class="reward-voucher">

                            <div class="voucher-icon">

                                <svg viewBox="0 0 90 75">

                                    <path d="M7 15 H83 V27
                                             Q67 37 83 47
                                             V60 H7 V47
                                             Q23 37 7 27Z"
                                          fill="#fffdf8"
                                          stroke="#20354b"
                                          stroke-width="2"/>

                                    <path d="M65 17 V58"
                                          stroke="#20354b"
                                          stroke-dasharray="3 3"/>

                                    <path d="M35 24 L39 33 L49 34
                                             L42 41 L44 51 L35 46
                                             L26 51 L28 41 L21 34
                                             L31 33Z"
                                          fill="#ffda76"
                                          stroke="#20354b"/>

                                </svg>

                            </div>

                            <div class="voucher-info">

                                <span class="reward-type">
                                    {{ __('staff.physical_reward') }}
                                </span>

                                <h3>{{ $item->reward->name }}</h3>

                                <p>{{ $item->reward->description }}</p>

                                <span class="milestone">

                                    {{ $item->reward->required_points }}
                                    {{ __('staff.points_milestone') }}

                                </span>

                            </div>

                            <form method="POST"
                                  action="{{ route('staff.rewards.receive', $item->id) }}"
                                  class="redeem-form"
                                  data-cmj-confirm="{{ __('staff.confirm_reward_handover') }}">

                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                       name="search"
                                       value="{{ $search }}">

                                <button type="submit"
                                        class="redeem-button">

                                    {{ __('staff.redeem_reward') }}

                                </button>

                            </form>

                        </div>

                    @empty

                        <div class="reward-empty">
                            {{ __('staff.no_physical_rewards') }}
                        </div>

                    @endforelse

                </section>

                {{-- Digital Achievements --}}

                <section class="reward-section">

                    <div class="reward-heading">

                        <h2>{{ __('staff.digital_achievements') }}</h2>

                        <span>{{ __('staff.display_only') }}</span>

                    </div>

                    <div class="achievement-grid">

                        @forelse($digitalRewards as $item)

                            <div class="achievement-card">

                                <div class="medal-icon">

                                    <svg viewBox="0 0 80 85">

                                        <path d="M22 2 H36 L49 34 H35Z"
                                              fill="#20354b"/>

                                        <path d="M44 2 H58 L45 34 H31Z"
                                              fill="#20354b"/>

                                        <circle cx="40" cy="54" r="26"
                                                fill="#ffda76"
                                                stroke="#20354b"
                                                stroke-width="2"/>

                                        <circle cx="40" cy="54" r="20"
                                                fill="#fffdf8"
                                                stroke="#20354b"/>

                                        <path d="M40 37 L45 48 L57 54
                                                 L45 60 L40 71 L35 60
                                                 L23 54 L35 48Z"
                                              fill="#20354b"/>

                                    </svg>

                                </div>

                                <div class="achievement-info">

                                    <h3>{{ $item->reward->name }}</h3>

                                    <p>
                                        {{ $item->reward->required_points }}
                                        {{ __('staff.points_milestone') }}
                                    </p>

                                    <span>
                                        {{ __('staff.digital_achievement') }}
                                    </span>

                                </div>

                            </div>

                        @empty

                            <div class="reward-empty">
                                {{ __('staff.no_digital_achievements') }}
                            </div>

                        @endforelse

                    </div>

                </section>

                {{-- Redemption History --}}

                <section class="history-section">

                    <details>

                        <summary>

                            {{ __('staff.redemption_history') }}

                            <span>
                                {{ $receivedRewards->count() }}
                                {{ __('staff.received') }}
                            </span>

                        </summary>

                        <div class="history-list">

                            @forelse($receivedRewards as $item)

                                <div class="history-item">

                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7">

                                        <circle cx="12" cy="12" r="9"/>
                                        <path d="M8 12l3 3 5-6"/>

                                    </svg>

                                    <div>

                                        <strong>
                                            {{ $item->reward->name }}
                                        </strong>

                                        <p>{{ __('staff.physical_reward') }}</p>

                                    </div>

                                    <span class="received-label">
                                        {{ __('staff.received') }}
                                    </span>

                                </div>

                            @empty

                                <p class="history-empty">
                                    {{ __('staff.no_received_rewards') }}
                                </p>

                            @endforelse

                        </div>

                    </details>

                </section>

            </article>

        @empty

            <div class="reward-welcome">

                <h2>{{ __('staff.no_children_found') }}</h2>

                <p>{{ __('staff.try_another_name') }}</p>

            </div>

        @endforelse

        <div class="pagination-container">

            {{ $children->links('components.pagination.visitor') }}

        </div>

    @else

        <div class="reward-welcome">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.4">

                <circle cx="10" cy="10" r="7"/>
                <path d="M15 15l6 6"/>

            </svg>

            <h2>{{ __('staff.search_for_explorer') }}</h2>

            <p>
                {{ __('staff.passport_rewards_info') }}
            </p>

        </div>

    @endisset

</div>

@endsection
