<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Children's Museum Jordan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@700&family=Great+Vibes&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/masterpiece/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">
    <script src="{{ asset('js/shared/popup.js') }}"></script>
</head>

<body class="mp-auth mp-auth--public">

<div class="au">

    @include('auth.partials.art', ['variant' => 'public'])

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

            <span class="au-kick" data-en="Welcome back" data-ar="أهلاً بعودتك">Welcome back</span>

            <h2 data-en="Sign in to CMJ Q" data-ar="سجّل الدخول إلى CMJ Q">Sign in to CMJ Q</h2>

            <p class="au-sub" data-en="One sign-in for visitors and museum staff." data-ar="تسجيل دخول واحد للزوار وموظفي المتحف.">One sign-in for visitors and museum staff.</p>

            <div class="au-roles" aria-hidden="true">
                <div class="au-role">
                    <i class="c-sun"><svg viewBox="0 0 24 24"><path d="M3 9V6a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v3a3 3 0 0 0 0 6v3a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-3a3 3 0 0 0 0-6z"/></svg></i>
                    <span><b data-en="Visitors" data-ar="الزوار">Visitors</b><small data-en="Bookings, tickets, passport" data-ar="الحجوزات والتذاكر والجواز">Bookings, tickets, passport</small></span>
                </div>
                <div class="au-role">
                    <i class="c-mint"><svg viewBox="0 0 24 24"><path d="M4 7V5a1 1 0 0 1 1-1h2M17 4h2a1 1 0 0 1 1 1v2M20 17v2a1 1 0 0 1-1 1h-2M7 20H5a1 1 0 0 1-1-1v-2M4 12h16"/></svg></i>
                    <span><b data-en="Staff" data-ar="الموظفون">Staff</b><small data-en="Scanner, queue, rewards" data-ar="الماسح والطابور والمكافآت">Scanner, queue, rewards</small></span>
                </div>
            </div>

            @if(session('success'))
                <div data-cmj-popup="success" hidden>{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div data-cmj-popup="error" hidden>{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" class="au-form">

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
                <span data-en="Don't have an account?" data-ar="ليس لديك حساب؟">Don't have an account?</span>
                <a href="{{ route('register') }}" data-en="Create account" data-ar="إنشاء حساب">Create account</a>
            </p>

        </section>

        <footer class="au-foot" data-en="Children's Museum Jordan · CMJ Q" data-ar="متحف الأطفال الأردن · نظام الطابور الذكي">Children's Museum Jordan · CMJ Q</footer>

    </main>

</div>

<script src="{{ asset('js/auth/login.js') }}"></script>
<script src="{{ asset('js/masterpiece/auth.js') }}"></script>

</body>
</html>
