<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Staff Dashboard') | CMJ Q</title>

    <link rel="stylesheet"
          href="{{ asset('css/staff/layout.css') }}">

    @stack('styles')

<link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">
<script src="{{ asset('js/shared/popup.js') }}"></script>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <h2>CMJ Q</h2>
            <p>Staff Portal</p>
        </div>

        <nav>

            <a href="{{ route('staff.dashboard') }}"
               class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('staff.scanner.index') }}"
               class="{{ request()->routeIs('staff.scanner.*') ? 'active' : '' }}">
                QR Scanner
            </a>

            <a href="{{ route('staff.queue.index') }}"
               class="{{ request()->routeIs('staff.queue.*') ? 'active' : '' }}">
                Queue Management
            </a>

            <a href="{{ route('staff.bookings.index') }}"
               class="{{ request()->routeIs('staff.bookings.*') ? 'active' : '' }}">
                Bookings
            </a>

            <a href="{{ route('staff.rewards.index') }}"
               class="{{ request()->routeIs('staff.rewards.*') ? 'active' : '' }}">
                Reward Redemption
            </a>

            <a href="{{ route('staff.profile.index') }}"
               class="{{ request()->routeIs('staff.profile.*') ? 'active' : '' }}">
                My Profile
            </a>

        </nav>

        <form action="{{ route('logout') }}"
              method="POST"
              class="logout-form">

            @csrf

            <button type="submit">
                Logout
            </button>

        </form>

    </aside>


    <main class="main-content">

        <header class="topbar">

            <div>
                <strong>Children's Museum Jordan</strong>
                <p>Smart Queue System</p>
            </div>

            <div class="staff-account">

                <div class="avatar">

                    {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div>

                    <strong>{{ auth()->user()->name }}</strong>

                    <p>Staff Member</p>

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