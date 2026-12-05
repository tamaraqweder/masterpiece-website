<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Home') | CMJ Q</title>

    <!-- Google Fonts -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Visitor CSS -->

    <link rel="stylesheet" href="{{ asset('css/visitor/home.css') }}">

    @stack('styles')

    <link rel="stylesheet" href="{{ asset('css/visitor/booking.css') }}">

</head>

<body class="visitor-body">

    <!-- Navbar -->

    @include('components.visitor.navbar')


    <!-- Page Content -->

    <main class="vh" id="top">

        @yield('content')

    </main>


    <!-- Footer -->

    @include('components.visitor.footer')


    <!-- Visitor JavaScript -->

    <script src="{{ asset('js/visitor/layout.js') }}"></script>

    @stack('scripts')

</body>

</html>