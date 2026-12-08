<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>{{ $campaign->title }} | CMJ Q</title>

    <meta property="og:title"
          content="{{ $campaign->title }}">

    <meta property="og:description"
          content="{{ \Illuminate\Support\Str::limit($campaign->ai_content['caption'] ?? '', 160) }}">

    <meta property="og:image"
          content="{{ asset('storage/' . $campaign->poster_image) }}">

    <meta property="og:url"
          content="{{ request()->fullUrl() }}">

    <meta property="og:type" content="website">

    <link rel="stylesheet"
          href="{{ asset('landing/css/campaign-public.css') }}">

<link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">
<script src="{{ asset('js/shared/popup.js') }}"></script>
</head>

<body>

    <header class="campaign-navbar">

        <a href="{{ route('landing') }}" class="brand">
            CMJ Q
        </a>

        <a href="{{ route('landing') }}" class="home-link">
            Back to Museum
        </a>

    </header>

    <main class="campaign-container">

        <div class="campaign-card">

            <div class="campaign-artwork">

                <img src="{{ asset('storage/' . $campaign->poster_image) }}"
                     alt="{{ $campaign->title }}">

            </div>

            <div class="campaign-information">

                <span class="campaign-label">
                    Museum Campaign
                </span>

                <h1 dir="auto">
                    {{ $campaign->title }}
                </h1>

                @if($campaign->start_date && $campaign->end_date)

                    <div class="campaign-dates">

                        {{ \Carbon\Carbon::parse($campaign->start_date)->format('M d, Y') }}

                        -

                        {{ \Carbon\Carbon::parse($campaign->end_date)->format('M d, Y') }}

                    </div>

                @endif

                <div class="campaign-caption" dir="auto">

                    {{ $campaign->ai_content['caption'] ?? '' }}

                </div>

                <a href="{{ route('landing') }}#book"
                   class="book-button">

                    Book Your Visit

                </a>

                <a href="{{ route('landing') }}"
                   class="explore-button">

                    Explore the Museum

                </a>

            </div>

        </div>

    </main>

    <footer class="campaign-footer">

        CMJ Q | Children's Museum Jordan

        <p>Graduation Project - Demonstration Website</p>

    </footer>

</body>
</html>