@php

    // Same routes and labels as before; grouped for the Masterpiece sidebar.
    $groups = [
        [
            ['admin.dashboard', 'Dashboard', 'grid'],
        ],
        [
            ['admin.users.index', 'Users', 'users'],
            ['admin.staff.index', 'Staff Requests', 'shield'],
            ['admin.bookings.index', 'Bookings', 'calendar'],
        ],
        [
            ['admin.ticket-types.index', 'Ticket Types', 'ticket'],
            ['admin.time-slots.index', 'Time Slots', 'clock'],
            ['admin.payments.index', 'Payments', 'credit-card'],
        ],
        [
            ['admin.reviews.index', 'Reviews', 'chat'],
            ['admin.rewards.index', 'Rewards', 'gift'],
            ['admin.campaigns.index', 'AI Campaign Studio', 'sparkles'],
        ],
    ];

@endphp

<aside class="nx-dashboard__sidebar mp-side">

    <div class="nx-sidebar__brand mp-side-brand">
        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : '#' }}" class="mp-logo">
            <span class="mp-logo-mark" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="mp-logo-txt">
                <b>Children’s Museum</b>
                <small>Admin · CMJ Q</small>
            </span>
        </a>
    </div>

    <nav class="nx-sidebar__nav mp-side-nav">

        @foreach ($groups as $links)
            <div class="mp-side-group">
                @foreach ($links as [$route, $label, $icon])
                    <a href="{{ Route::has($route) ? route($route) : '#' }}"
                       class="nx-sidebar__link {{ request()->routeIs($route) || request()->routeIs(str_replace('.index', '.*', $route)) ? 'is-active' : '' }}">
                        @include('layouts.dashboard.partials.icon', ['name' => $icon])
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach

    </nav>

    <div class="nx-sidebar__footer mp-side-foot">

        <a href="{{ Route::has('admin.profile.index') ? route('admin.profile.index') : '#' }}"
           class="nx-sidebar__link {{ request()->routeIs('admin.profile.*') ? 'is-active' : '' }}">
            @include('layouts.dashboard.partials.icon', ['name' => 'user'])
            <span>My Profile</span>
        </a>

        @auth
            @if (Route::has('admin.logout'))
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="nx-sidebar__link mp-logout">
                        @include('layouts.dashboard.partials.icon', ['name' => 'logout'])
                        <span>Logout</span>
                    </button>
                </form>
            @endif
        @endauth

    </div>

</aside>
