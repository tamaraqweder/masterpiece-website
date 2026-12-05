@php

    $links = [
        ['Home', 'grid', ''],
        ['Book a Visit', 'calendar', '#available-slots'],
        ['My Bookings', 'calendar', '#my-bookings'],
        ['Adventure Passport', 'layers', '#passports'],
        ['My Rewards', 'star', '#rewards'],
        ['Museum Campaigns', 'cpu', '#campaigns'],
        ['Notifications', 'layers', '#notifications'],
    ];

@endphp

<aside class="nx-dashboard__sidebar">

    <div class="nx-sidebar__brand">

        <x-brand-logo />

    </div>

    <nav class="nx-sidebar__nav">

        @foreach ($links as [$label, $icon, $section])

            <a href="{{ route('visitor.home') . $section }}"
               class="nx-sidebar__link {{ $loop->first && request()->routeIs('visitor.home') ? 'is-active' : '' }}">

                @include('layouts.dashboard.partials.icon', [
                    'name' => $icon
                ])

                <span>{{ $label }}</span>

            </a>

        @endforeach

    </nav>

    <div class="nx-sidebar__footer">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button type="submit" class="nx-sidebar__link">

                Logout

            </button>

        </form>

    </div>

</aside>