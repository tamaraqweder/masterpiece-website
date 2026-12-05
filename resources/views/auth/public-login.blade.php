
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Children's Museum Jordan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('landing/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
</head>

<body>

<header class="login-header">

    <a class="brand" href="{{ route('landing') }}">

        <span class="brand-mark">
            <i></i><i></i><i></i>
        </span>

        <span>
            <b data-en="Children's Museum Jordan"
               data-ar="متحف الأطفال الأردن">
                Children's Museum Jordan
            </b>

            <small>CMJ Q</small>
        </span>

    </a>

    <div class="header-tools">

        <a class="btn ghost"
           href="{{ route('landing') }}"
           data-en="Back to museum"
           data-ar="العودة إلى المتحف">
            Back to museum
        </a>

        <button type="button"
                class="language-button"
                id="languageButton">
            العربية
        </button>

    </div>

</header>

<main class="login-main">

    <div class="login-container">

        <section class="login-brand">

            <div>

                <span class="eyebrow"
                      data-en="THE CHILDREN'S MUSEUM JORDAN"
                      data-ar="متحف الأطفال الأردن">
                    THE CHILDREN'S MUSEUM JORDAN
                </span>

                <h1 data-en="Discover. Learn. Explore."
                    data-ar="اكتشف. تعلّم. استكشف.">
                    Discover. Learn. Explore.
                </h1>

                <p data-en="A world of curiosity and discovery awaits."
                   data-ar="عالم من الفضول والاكتشاف بانتظارك.">
                    A world of curiosity and discovery awaits.
                </p>

            </div>

            <img class="museum-photo"
                 src="{{ asset('landing/images/museum.png') }}"
                 alt="The Children's Museum Jordan">

        </section>

        <section class="login-form">

            <span class="eyebrow"
                  data-en="CMJ Q"
                  data-ar="نظام الطابور الذكي">
                CMJ Q
            </span>

            <h2 data-en="Welcome back!"
                data-ar="أهلاً بعودتك!">
                Welcome back!
            </h2>

            <p class="login-subtitle"
               data-en="Sign in to your visitor or staff account."
               data-ar="سجّل الدخول إلى حساب الزائر أو الموظف.">
                Sign in to your visitor or staff account.
            </p>

            <!-- Success Message -->

            @if (session('success'))

                <div role="status"
                     style="color: #166534;
                            background: #dcfce7;
                            padding: 12px;
                            border-radius: 8px;
                            margin-bottom: 15px;">

                    {{ session('success') }}

                </div>

            @endif

            <!-- Error Message -->

            @if ($errors->any())

                <div class="error-message" role="alert">
                    {{ $errors->first() }}
                </div>

            @endif

            <!-- Login Form -->

            <form method="POST" action="{{ route('login.submit') }}">

                @csrf

                <div class="form-group">

                    <label for="email"
                           data-en="Email address"
                           data-ar="البريد الإلكتروني">
                        Email address
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Enter your email"
                           data-placeholder-en="Enter your email"
                           data-placeholder-ar="أدخل بريدك الإلكتروني"
                           autocomplete="username"
                           dir="ltr"
                           required>

                </div>

                <div class="form-group">

                    <label for="password"
                           data-en="Password"
                           data-ar="كلمة المرور">
                        Password
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           data-placeholder-en="Enter your password"
                           data-placeholder-ar="أدخل كلمة المرور"
                           autocomplete="current-password"
                           required>

                </div>

                <button type="submit"
                        class="btn primary lg block"
                        data-en="Sign in"
                        data-ar="تسجيل الدخول">
                    Sign in
                </button>

            </form>

            <!-- Register Link -->

            <p style="text-align: center; margin-top: 20px;">

                <span data-en="Don't have an account?"
                      data-ar="ليس لديك حساب؟">
                    Don't have an account?
                </span>

                <a href="{{ route('register') }}"
                   style="font-weight: 600;"
                   data-en="Create account"
                   data-ar="إنشاء حساب">
                    Create account
                </a>

            </p>

            <!-- Admin Portal Link -->

            <p style="text-align: center;
                      margin-top: 18px;
                      padding-top: 15px;
                      border-top: 1px solid #e6e0d7;">

                <a href="{{ url('/admin/login') }}"
                   style="font-size: 13px;
                          font-weight: 600;
                          color: #657080;"
                   data-en="Admin Portal"
                   data-ar="بوابة الإدارة">

                    Admin Portal

                </a>

            </p>

            <!-- Footer -->

            <div class="login-footer"
                 data-en="Children's Museum Jordan - CMJ Q"
                 data-ar="متحف الأطفال الأردن - نظام الطابور الذكي">

                Children's Museum Jordan - CMJ Q

            </div>

        </section>

    </div>

</main>

<script src="{{ asset('js/auth/login.js') }}"></script>

</body>
</html>
