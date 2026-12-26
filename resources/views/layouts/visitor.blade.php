<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Home') | CMJ Q</title>

    <!-- Google Fonts -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@700&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Shared Design System -->

    <link rel="stylesheet" href="{{ asset('css/visitor/base.css') }}">

    <link rel="stylesheet" href="{{ asset('css/visitor/layout.css') }}">

    <link rel="stylesheet" href="{{ asset('css/visitor/components.css') }}">

    <!-- Page Specific CSS -->

    @stack('styles')

<link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">
<script src="{{ asset('js/shared/popup.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/shared/chatbot.css') }}">

    {{-- Masterpiece redesign: loaded last so it styles every visitor page --}}
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor.css') }}">
</head>

<body class="visitor-body mp-visitor">

    @include('components.visitor.navbar')

    <main class="vh" id="top">

        @yield('content')

    </main>

    @include('components.visitor.footer')

    <!-- Shared JavaScript -->

    <script src="{{ asset('js/visitor/layout.js') }}"></script>

    <!-- Page Specific JavaScript -->

    @stack('scripts')

@include('components.chatbot')

<script src="{{ asset('js/shared/chatbot.js') }}"></script>
</body>

</html>