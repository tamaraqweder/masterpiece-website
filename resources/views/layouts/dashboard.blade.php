<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | CMJ Q</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@700&family=Great+Vibes&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/dashboard/design-tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard/typography.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard/components.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard/utilities.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard/responsive.css') }}">

    @include('layouts.dashboard.partials.app-compat-styles')
    @include('layouts.dashboard.partials.shell-styles')

    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/details.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/pagination.css') }}">

    <script src="{{ asset('js/admin/language-init.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('css/admin/dashboard-language.css') }}">

<link rel="stylesheet" href="{{ asset('css/admin/tables.css') }}">
<link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">
<script src="{{ asset('js/shared/popup.js') }}"></script>

    {{-- Masterpiece redesign: loaded last so it styles every admin page --}}
    <link rel="stylesheet" href="{{ asset('css/masterpiece/admin.css') }}">
</head>

<body class="nx-shell-body mp-admin mp-role-{{ auth()->user()->role }}">

    @php
        $role = auth()->user()->role;
    @endphp

    <div class="nx-dashboard" id="nxDashboard" data-role="{{ $role }}">

        @if ($role === 'admin')

            @include('layouts.dashboard.sidebars.admin')

        @elseif ($role === 'visitor')

            @include('layouts.dashboard.sidebars.visitor')

        @endif

        <div class="nx-dashboard__content">

            @include('layouts.dashboard.header')

            <main class="nx-dashboard__main" id="nx-main">

                @yield('content')

            </main>

        </div>

    </div>

    @include('layouts.dashboard.partials.shell-script')

    @stack('scripts')
    <script src="{{ asset('js/admin/auto-filters.js') }}" defer></script>

    <script src="{{ asset('js/admin/language.js') }}" defer></script>

</body>
</html>