@php
    $isAr = app()->getLocale() === 'ar';
    $tr = fn ($en, $ar) => $isAr ? $ar : $en;

    // Same routes as before.
    $staffLinks = [
        ['staff.dashboard', 'staff.dashboard', 'Dashboard', 'لوحة التحكم', '<rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>'],
        ['staff.scanner.index', 'staff.scanner.*', 'QR Scanner', 'ماسح QR', '<path d="M4 8V5a1 1 0 0 1 1-1h3M16 4h3a1 1 0 0 1 1 1v3M20 16v3a1 1 0 0 1-1 1h-3M8 20H5a1 1 0 0 1-1-1v-3M4 12h16"/>'],
        ['staff.queue.index', 'staff.queue.*', 'Queue Management', 'إدارة الطابور', '<circle cx="7" cy="7" r="3"/><circle cx="17" cy="7" r="3"/><path d="M2 20v-1a5 5 0 0 1 10 0v1M12 20v-1a5 5 0 0 1 10 0v1"/>'],
        ['staff.bookings.index', 'staff.bookings.*', 'Bookings', 'الحجوزات', '<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M16 3v4M8 3v4M3 10h18"/>'],
        ['staff.rewards.index', 'staff.rewards.*', 'Reward Redemption', 'استلام المكافآت', '<rect x="3" y="8" width="18" height="13" rx="2"/><path d="M12 8v13M3 12h18M12 8S10 3 7.5 4 8 8 12 8zM12 8s2-5 4.5-4S16 8 12 8z"/>'],
        ['staff.profile.index', 'staff.profile.*', 'My Profile', 'ملفي الشخصي', '<circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/>'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Staff Dashboard') | CMJ Q</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@700&family=Great+Vibes&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/staff/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/staff/language.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">

    @stack('styles')

    {{-- Masterpiece redesign: loaded last so it styles every staff page --}}
    <link rel="stylesheet" href="{{ asset('css/masterpiece/staff.css') }}">

    <script src="{{ asset('js/shared/popup.js') }}"></script>
    <script src="{{ asset('js/staff/language.js') }}" defer></script>
</head>

<body class="mp-staff">

    <aside class="sidebar" id="staffSidebar">

        <a class="brand" href="{{ route('staff.dashboard') }}">
            <span class="mp-logo-mark" aria-hidden="true"><i></i><i></i><i></i></span>
            <span>
                <h2>{{ $tr('Children’s Museum', 'متحف الأطفال') }}</h2>
                <p>{{ $tr('Staff Portal', 'بوابة الموظفين') }} · CMJ Q</p>
            </span>
        </a>

        <nav>
            @foreach ($staffLinks as [$route, $pattern, $en, $ar, $icon])
                <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icon !!}</svg>
                    <span>{{ $tr($en, $ar) }}</span>
                </a>
            @endforeach
        </nav>

        <div class="mp-side-card">
            <b>{{ $tr('On the floor today', 'في القاعة اليوم') }}</b>
            <span>{{ now()->locale($isAr ? 'ar' : 'en')->translatedFormat('l, d M') }}</span>
            <a href="{{ route('staff.scanner.index') }}">{{ $tr('Open scanner', 'افتح الماسح') }}</a>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 8l-4 4 4 4M6 12h10"/></svg>
                <span>{{ $tr('Logout', 'تسجيل الخروج') }}</span>
            </button>
        </form>

    </aside>

    <div class="mp-scrim" id="staffScrim" hidden></div>

    <main class="main-content">

        <header class="topbar">

            <div class="mp-top-left">
                <button type="button" class="mp-burger" id="staffMenu" aria-controls="staffSidebar" aria-expanded="false" aria-label="{{ $tr('Menu', 'القائمة') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                </button>
                <div>
                    <strong>@yield('title', $tr('Dashboard', 'لوحة التحكم'))</strong>
                    <p>{{ $tr("Children's Museum Jordan · Smart Queue", 'متحف الأطفال الأردني · الطابور الذكي') }}</p>
                </div>
            </div>

            <div class="staff-account">

                <button type="button" id="visitor-language">{{ $isAr ? 'EN' : 'AR' }}</button>

                <div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>

                <div class="mp-me">
                    <strong>{{ auth()->user()->name }}</strong>
                    <p>{{ $tr('Staff Member', 'موظف') }}</p>
                </div>

            </div>
        </header>

        <div class="page-content">
            @yield('content')
        </div>

    </main>

    <script>
        (function () {
            var side = document.getElementById('staffSidebar'), btn = document.getElementById('staffMenu'), scrim = document.getElementById('staffScrim');
            if (!side || !btn) return;
            function set(open) { side.classList.toggle('open', open); scrim.hidden = !open; btn.setAttribute('aria-expanded', open ? 'true' : 'false'); }
            btn.addEventListener('click', function () { set(!side.classList.contains('open')); });
            scrim.addEventListener('click', function () { set(false); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') set(false); });
        })();
    </script>

    @stack('scripts')

</body>
</html>
