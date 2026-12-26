<header class="nx-topbar mp-top">

    <div class="nx-topbar__left">

        <button type="button" id="sidebarToggle" class="nx-btn nx-btn--ghost mp-burger" aria-label="Toggle sidebar">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M4 7h16M4 12h16M4 17h10"/>
            </svg>
        </button>

        <div class="mp-top-title">
            <small>{{ ucfirst(auth()->user()->role) }} Dashboard</small>
            <strong>@yield('title', 'Dashboard')</strong>
        </div>

    </div>

    <div class="nx-topbar__right">

        <span class="mp-today" aria-hidden="true">
            @include('layouts.dashboard.partials.icon', ['name' => 'calendar', 'size' => 16])
            {{ now()->format('D, d M Y') }}
        </span>

        @if (Route::has('landing'))
            <a class="mp-top-link" href="{{ route('landing') }}" target="_blank" rel="noopener" aria-label="Open public site">
                @include('layouts.dashboard.partials.icon', ['name' => 'globe', 'size' => 18])
            </a>
        @endif

        <button type="button" id="languageToggle" aria-label="Change language">AR</button>

        <div class="mp-me">
            <div class="nx-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <small>
                    @if (auth()->user()->role === 'admin')
                        Administrator
                    @elseif (auth()->user()->role === 'visitor')
                        Visitor
                    @else
                        Staff
                    @endif
                </small>
            </div>
        </div>

    </div>

</header>
