<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Children's Museum Jordan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('landing/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
<link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">
<script src="{{ asset('js/shared/popup.js') }}"></script>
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

                <p data-en="Start your journey with us."
                   data-ar="ابدأ رحلتك معنا.">
                    Start your journey with us.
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

            <h2 data-en="Create an account"
                data-ar="إنشاء حساب">
                Create an account
            </h2>

            <p class="login-subtitle"
               data-en="Join the Children's Museum Jordan."
               data-ar="انضم إلى متحف الأطفال الأردن.">
                Join the Children's Museum Jordan.
            </p>


            <!-- Validation Errors -->

            @if($errors->any())
    <div data-cmj-popup="error" hidden>
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif


            <!-- Register Form -->

            <form method="POST" action="{{ route('register.submit') }}">

                @csrf


                <!-- Full Name -->

                <div class="form-group">

                    <label for="name"
                           data-en="Full name"
                           data-ar="الاسم الكامل">
                        Full name
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Enter your full name"
                           data-placeholder-en="Enter your full name"
                           data-placeholder-ar="أدخل اسمك الكامل"
                           required>

                </div>


                <!-- Email -->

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
                           dir="ltr"
                           required>

                </div>


                <!-- Phone -->

                <div class="form-group">

                    <label for="phone"
                           data-en="Phone number (optional)"
                           data-ar="رقم الهاتف (اختياري)">
                        Phone number (optional)
                    </label>

                    <input type="tel"
                           id="phone"
                           name="phone"
                           value="{{ old('phone') }}"
                           placeholder="Enter your phone number"
                           data-placeholder-en="Enter your phone number"
                           data-placeholder-ar="أدخل رقم هاتفك"
                           dir="ltr">

                </div>


                <!-- Account Type -->

                <div class="form-group">

                    <label for="role"
                           data-en="Account type"
                           data-ar="نوع الحساب">
                        Account type
                    </label>

                    <select id="role" name="role" required>

                        <option value="visitor"
                                data-en="Visitor"
                                data-ar="زائر"
                                @selected(old('role', 'visitor') === 'visitor')>
                            Visitor
                        </option>

                        <option value="staff"
                                data-en="Staff"
                                data-ar="موظف"
                                @selected(old('role') === 'staff')>
                            Staff
                        </option>

                    </select>

                </div>


                <!-- Password -->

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
                           autocomplete="new-password"
                           minlength="8"
                           required>

                </div>


                <!-- Confirm Password -->

                <div class="form-group">

                    <label for="password_confirmation"
                           data-en="Confirm password"
                           data-ar="تأكيد كلمة المرور">
                        Confirm password
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           placeholder="Confirm your password"
                           data-placeholder-en="Confirm your password"
                           data-placeholder-ar="أكد كلمة المرور"
                           autocomplete="new-password"
                           minlength="8"
                           required>

                </div>


                <button type="submit"
                        class="btn primary lg block"
                        data-en="Create account"
                        data-ar="إنشاء حساب">

                    Create account

                </button>

            </form>


            <!-- Login Link -->

            <p style="text-align: center; margin-top: 20px;">

                <span data-en="Already have an account?"
                      data-ar="لديك حساب بالفعل؟">
                    Already have an account?
                </span>

                <a href="{{ route('login') }}"
                   style="font-weight: 600;"
                   data-en="Sign in"
                   data-ar="تسجيل الدخول">
                    Sign in
                </a>

            </p>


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