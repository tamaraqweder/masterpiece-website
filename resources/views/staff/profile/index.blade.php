
@extends('layouts.staff')

@php
    $ar = app()->isLocale('ar');
    $t = fn($en, $arText) => $ar ? $arText : $en;
@endphp

@section('title', $t('My Profile', 'ملفي الشخصي'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/staff/profile.css') }}">
@endpush

@section('content')

<div class="profile-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">{{ $t('STAFF PORTAL', 'بوابة الموظفين') }}</span>
            <h1>{{ $t('My Profile', 'ملفي الشخصي') }}</h1>
            <p>{{ $t('Manage your personal information and account security.', 'إدارة معلوماتك الشخصية وأمان حسابك.') }}</p>
        </div>
    </div>

    @if(session('success'))
        <div data-cmj-popup="success" hidden>{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div data-cmj-popup="error" hidden>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="profile-header">

        <div class="profile-avatar">
            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
        </div>

        <div class="profile-identity">
            <span class="profile-role">{{ $t('STAFF MEMBER', 'موظف') }}</span>
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>
        </div>

        <div class="account-status">
            <span class="status-dot"></span>

            @if($user->status === 'active')
                {{ $t('Active Account', 'حساب نشط') }}
            @else
                {{ ucfirst($user->status) }} {{ $t('Account', 'الحساب') }}
            @endif
        </div>

    </div>

    <div class="profile-grid">

        <section class="profile-card">

            <div class="profile-card-heading">
                <div class="profile-icon yellow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21v-2a8 8 0 0116 0v2"/>
                    </svg>
                </div>

                <div>
                    <h2>{{ $t('Personal Information', 'المعلومات الشخصية') }}</h2>
                    <p>{{ $t('Update your account details.', 'تحديث بيانات حسابك.') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('staff.profile.update') }}" class="profile-form">
                @csrf
                @method('PUT')

                <div class="profile-field">
                    <label for="name">{{ $t('Full Name', 'الاسم الكامل') }}</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required>
                </div>

                <div class="profile-field">
                    <label for="email">{{ $t('Email Address', 'البريد الإلكتروني') }}</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required>
                </div>

                <div class="profile-field">
                    <label for="phone">{{ $t('Phone Number', 'رقم الهاتف') }}</label>
                    <input type="tel"
                           id="phone"
                           name="phone"
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="{{ $t('Enter phone number', 'أدخل رقم الهاتف') }}">
                </div>

                <button type="submit" class="profile-button">
                    {{ $t('Save Changes', 'حفظ التغييرات') }}
                </button>
            </form>

        </section>

        <section class="profile-card">

            <div class="profile-card-heading">
                <div class="profile-icon sky">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="4" y="10" width="16" height="11" rx="2"/>
                        <path d="M8 10V6a4 4 0 018 0v4"/>
                        <circle cx="12" cy="15" r="1"/>
                        <path d="M12 16v2"/>
                    </svg>
                </div>

                <div>
                    <h2>{{ $t('Change Password', 'تغيير كلمة المرور') }}</h2>
                    <p>{{ $t('Keep your account secure.', 'حافظ على أمان حسابك.') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('staff.profile.password') }}" class="profile-form">
                @csrf
                @method('PUT')

                <div class="profile-field">
                    <label for="current_password">{{ $t('Current Password', 'كلمة المرور الحالية') }}</label>
                    <input type="password"
                           id="current_password"
                           name="current_password"
                           autocomplete="current-password"
                           placeholder="{{ $t('Enter current password', 'أدخل كلمة المرور الحالية') }}"
                           required>
                </div>

                <div class="profile-field">
                    <label for="password">{{ $t('New Password', 'كلمة المرور الجديدة') }}</label>
                    <input type="password"
                           id="password"
                           name="password"
                           autocomplete="new-password"
                           placeholder="{{ $t('At least 8 characters', '8 أحرف على الأقل') }}"
                           minlength="8"
                           required>
                </div>

                <div class="profile-field">
                    <label for="password_confirmation">{{ $t('Confirm Password', 'تأكيد كلمة المرور') }}</label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           autocomplete="new-password"
                           placeholder="{{ $t('Confirm new password', 'أعد إدخال كلمة المرور الجديدة') }}"
                           minlength="8"
                           required>
                </div>

                <button type="submit" class="profile-button">
                    {{ $t('Update Password', 'تحديث كلمة المرور') }}
                </button>
            </form>

        </section>

    </div>

</div>

@endsection
