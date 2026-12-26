<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | Children's Museum Jordan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@700&family=Great+Vibes&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/masterpiece/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">
    <script src="{{ asset('js/shared/popup.js') }}"></script>
</head>

<body class="mp-auth mp-auth--admin">

<div class="au">

    @include('auth.partials.art', ['variant' => 'admin'])

    <main class="au-main">

        <header class="au-top">
            <a class="au-brand" href="{{ route('landing') }}">
                <span class="au-mark"><i></i><i></i><i></i></span>
                <span>
                    <b data-en="Children’s Museum" data-ar="متحف الأطفال">Children’s Museum</b>
                    <small>Jordan · CMJ Q</small>
                </span>
            </a>
            <div class="au-tools">
                <a class="au-link" href="{{ route('landing') }}" data-en="Back to museum" data-ar="العودة إلى المتحف">Back to museum</a>
                <button type="button" class="au-lang" id="languageButton">العربية</button>
            </div>
        </header>

        <section class="au-card">

            <span class="au-badge">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 6v6c0 5 3.4 8.4 8 9 4.6-.6 8-4 8-9V6l-8-3z"/></svg>
                <span data-en="Administration" data-ar="الإدارة">Administration</span>
            </span>

            <h2 data-en="Admin sign in" data-ar="تسجيل دخول الإدارة">Admin sign in</h2>

            <p class="au-sub" data-en="Sign in to your administrator account." data-ar="سجّل الدخول إلى حساب الإدارة.">Sign in to your administrator account.</p>

            @if(session('success'))
                <div data-cmj-popup="success" hidden>{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div data-cmj-popup="error" hidden>{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="au-form">

                @csrf

                <div class="au-field">
                    <label for="email" data-en="Email address" data-ar="البريد الإلكتروني">Email address</label>
                    <div class="au-input">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="Enter your email"
                               data-placeholder-en="Enter your email" data-placeholder-ar="أدخل بريدك الإلكتروني"
                               autocomplete="username" dir="ltr" required>
                    </div>
                </div>

                <div class="au-field">
                    <label for="password" data-en="Password" data-ar="كلمة المرور">Password</label>
                    <div class="au-input">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                        <input type="password" id="password" name="password"
                               placeholder="Enter your password"
                               data-placeholder-en="Enter your password" data-placeholder-ar="أدخل كلمة المرور"
                               autocomplete="current-password" required>
                        <button type="button" class="au-eye" data-toggle-password="password" aria-label="Show password">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="au-btn">
                    <span data-en="Sign in" data-ar="تسجيل الدخول">Sign in</span>
                    <svg class="au-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>

            </form>

            <p class="au-alt">
                <a href="{{ url('/login') }}" data-en="Back to visitor & staff login" data-ar="العودة إلى تسجيل دخول الزوار والموظفين">Back to visitor & staff login</a>
            </p>

        </section>

        <footer class="au-foot" data-en="Children's Museum Jordan · CMJ Q" data-ar="متحف الأطفال الأردن · نظام الطابور الذكي">Children's Museum Jordan · CMJ Q</footer>

    </main>

</div>

<script src="{{ asset('js/auth/login.js') }}"></script>
<script src="{{ asset('js/masterpiece/auth.js') }}"></script>

</body>
</html>
