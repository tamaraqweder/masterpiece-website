<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Children's Museum Jordan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@700&family=Great+Vibes&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/masterpiece/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">
    <script src="{{ asset('js/shared/popup.js') }}"></script>
</head>

<body class="mp-auth mp-auth--register">

<div class="au">

    @include('auth.partials.art', ['variant' => 'register'])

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

            <span class="au-kick" data-en="Join the museum" data-ar="انضم إلى المتحف">Join the museum</span>

            <h2 data-en="Create an account" data-ar="إنشاء حساب">Create an account</h2>

            <p class="au-sub" data-en="Join the Children's Museum Jordan." data-ar="انضم إلى متحف الأطفال الأردن.">Join the Children's Museum Jordan.</p>

            @if($errors->any())
                <div data-cmj-popup="error" hidden>
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="au-form">

                @csrf

                <fieldset class="au-type">
                    <legend data-en="Account type" data-ar="نوع الحساب">Account type</legend>

                    <label class="au-type-opt">
                        <input type="radio" name="role" value="visitor" @checked(old('role', 'visitor') === 'visitor') required>
                        <span class="au-type-card">
                            <i class="c-sun"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 9V6a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v3a3 3 0 0 0 0 6v3a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-3a3 3 0 0 0 0-6z"/></svg></i>
                            <b data-en="Visitor" data-ar="زائر">Visitor</b>
                            <small data-en="Book visits for your family" data-ar="احجز زيارات لعائلتك">Book visits for your family</small>
                        </span>
                    </label>

                    <label class="au-type-opt">
                        <input type="radio" name="role" value="staff" @checked(old('role') === 'staff')>
                        <span class="au-type-card">
                            <i class="c-mint"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg></i>
                            <b data-en="Staff" data-ar="موظف">Staff</b>
                            <small data-en="Needs admin approval" data-ar="يحتاج موافقة الإدارة">Needs admin approval</small>
                        </span>
                    </label>
                </fieldset>

                <div class="au-field">
                    <label for="name" data-en="Full name" data-ar="الاسم الكامل">Full name</label>
                    <div class="au-input">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/></svg>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               placeholder="Enter your full name"
                               data-placeholder-en="Enter your full name" data-placeholder-ar="أدخل اسمك الكامل" autocomplete="name" required>
                    </div>
                </div>

                <div class="au-row">
                    <div class="au-field">
                        <label for="email" data-en="Email address" data-ar="البريد الإلكتروني">Email address</label>
                        <div class="au-input">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="Enter your email"
                                   data-placeholder-en="Enter your email" data-placeholder-ar="أدخل بريدك الإلكتروني" autocomplete="email" dir="ltr" required>
                        </div>
                    </div>

                    <div class="au-field">
                        <label for="phone" data-en="Phone (optional)" data-ar="الهاتف (اختياري)">Phone (optional)</label>
                        <div class="au-input">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                   placeholder="Enter your phone number"
                                   data-placeholder-en="Enter your phone number" data-placeholder-ar="أدخل رقم هاتفك" autocomplete="tel" dir="ltr">
                        </div>
                    </div>
                </div>

                <div class="au-row">
                    <div class="au-field">
                        <label for="password" data-en="Password" data-ar="كلمة المرور">Password</label>
                        <div class="au-input">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            <input type="password" id="password" name="password"
                                   placeholder="At least 8 characters"
                                   data-placeholder-en="At least 8 characters" data-placeholder-ar="8 أحرف على الأقل"
                                   autocomplete="new-password" minlength="8" required>
                            <button type="button" class="au-eye" data-toggle-password="password" aria-label="Show password">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="au-field">
                        <label for="password_confirmation" data-en="Confirm password" data-ar="تأكيد كلمة المرور">Confirm password</label>
                        <div class="au-input">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l4 4L19 6"/></svg>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   placeholder="Confirm your password"
                                   data-placeholder-en="Confirm your password" data-placeholder-ar="أكد كلمة المرور"
                                   autocomplete="new-password" minlength="8" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="au-btn">
                    <span data-en="Create account" data-ar="إنشاء حساب">Create account</span>
                    <svg class="au-arrow" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>

            </form>

            <p class="au-alt">
                <span data-en="Already have an account?" data-ar="لديك حساب بالفعل؟">Already have an account?</span>
                <a href="{{ route('login') }}" data-en="Sign in" data-ar="تسجيل الدخول">Sign in</a>
            </p>

        </section>

        <footer class="au-foot" data-en="Children's Museum Jordan · CMJ Q" data-ar="متحف الأطفال الأردن · نظام الطابور الذكي">Children's Museum Jordan · CMJ Q</footer>

    </main>

</div>

<script src="{{ asset('js/auth/login.js') }}"></script>
<script src="{{ asset('js/masterpiece/auth.js') }}"></script>

</body>
</html>
