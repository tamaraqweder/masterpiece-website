<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Staff Dashboard') | CMJ Q</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Arabic:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/staff/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/staff/language.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">

    @stack('styles')

    <script src="{{ asset('js/shared/popup.js') }}"></script>
    <script src="{{ asset('js/staff/language.js') }}" defer></script>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <h2>CMJ Q</h2>
            <p data-en="Staff Portal" data-ar="بوابة الموظفين">Staff Portal</p>
        </div>

        <nav>
            <a href="{{ route('staff.dashboard') }}"
               class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}"
               data-en="Dashboard" data-ar="لوحة التحكم">Dashboard</a>

            <a href="{{ route('staff.scanner.index') }}"
               class="{{ request()->routeIs('staff.scanner.*') ? 'active' : '' }}"
               data-en="QR Scanner" data-ar="ماسح QR">QR Scanner</a>

            <a href="{{ route('staff.queue.index') }}"
               class="{{ request()->routeIs('staff.queue.*') ? 'active' : '' }}"
               data-en="Queue Management" data-ar="إدارة الطابور">Queue Management</a>

            <a href="{{ route('staff.bookings.index') }}"
               class="{{ request()->routeIs('staff.bookings.*') ? 'active' : '' }}"
               data-en="Bookings" data-ar="الحجوزات">Bookings</a>

            <a href="{{ route('staff.rewards.index') }}"
               class="{{ request()->routeIs('staff.rewards.*') ? 'active' : '' }}"
               data-en="Reward Redemption" data-ar="استلام المكافآت">Reward Redemption</a>

            <a href="{{ route('staff.profile.index') }}"
               class="{{ request()->routeIs('staff.profile.*') ? 'active' : '' }}"
               data-en="My Profile" data-ar="ملفي الشخصي">My Profile</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" data-en="Logout" data-ar="تسجيل الخروج">Logout</button>
        </form>

    </aside>

    <main class="main-content">

        <header class="topbar">

            <div>
                <strong data-en="Children's Museum Jordan"
                        data-ar="متحف الأطفال الأردن">Children's Museum Jordan</strong>

                <p data-en="Smart Queue System"
                   data-ar="نظام الطابور الذكي">Smart Queue System</p>
            </div>

            <div class="staff-account">

                <button type="button" id="visitor-language">
                    {{ app()->getLocale() === 'ar' ? 'EN' : 'AR' }}
                </button>

                <div class="avatar">
                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <p data-en="Staff Member" data-ar="موظف">Staff Member</p>
                </div>

            </div>
        </header>

        <div class="page-content">
            @yield('content')
        </div>

    </main>

    @stack('scripts')

</body>
</html>
