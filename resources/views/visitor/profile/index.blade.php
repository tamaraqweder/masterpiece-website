@extends('layouts.visitor')

@section('title', 'My Profile')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
@endpush

@section('content')

@php
    $roleTranslations = [
        'visitor' => 'زائر',
        'staff' => 'موظف',
        'admin' => 'مسؤول',
    ];

    $statusTranslations = [
        'active' => 'نشط',
        'inactive' => 'غير نشط',
        'pending' => 'قيد الانتظار',
        'rejected' => 'مرفوض',
    ];
@endphp

<div class="vk-page vk-profile">

    @if(session('success'))
        <div data-cmj-popup="success" hidden>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div data-cmj-popup="error" hidden>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="vk-profile-band">
        <div class="vk-body vk-profile-top">

            <div class="vk-profile-copy">
                <p class="vk-script" data-en="Explorer since day one" data-ar="مستكشف من أول يوم">Explorer since day one</p>
                <h1 data-en="My Profile" data-ar="الملف الشخصي">My Profile</h1>
                <p class="vk-lead"
                   data-en="Manage your personal information and account security."
                   data-ar="إدارة معلوماتك الشخصية وأمان حسابك.">
                    Manage your personal information and account security.
                </p>
            </div>

            {{-- Account Information: a member card --}}
            <section class="vk-member" aria-labelledby="vk-member-title">
                <div class="vk-member-head">
                    <span class="vk-member-brand">CMJ Q</span>
                    <h2 id="vk-member-title" data-en="Account Information" data-ar="معلومات الحساب">Account Information</h2>
                </div>

                <div class="vk-member-id">
                    <span class="vk-avatar vk-avatar--lg" aria-hidden="true">{{ mb_substr($user->name, 0, 1) }}</span>
                    <div>
                        <strong dir="auto">{{ $user->name }}</strong>
                        <span dir="ltr">{{ $user->email }}</span>
                    </div>
                </div>

                <dl class="vk-member-facts">
                    <div>
                        <dt data-en="Account Type:" data-ar="نوع الحساب:">Account Type:</dt>
                        <dd data-en="{{ ucfirst($user->role) }}"
                            data-ar="{{ $roleTranslations[$user->role] ?? $user->role }}">
                            {{ ucfirst($user->role) }}
                        </dd>
                    </div>
                    <div>
                        <dt data-en="Account Status:" data-ar="حالة الحساب:">Account Status:</dt>
                        <dd>
                            <span class="vk-status" data-status="{{ $user->status }}">
                                <i aria-hidden="true"></i>
                                <span data-en="{{ ucfirst($user->status) }}"
                                      data-ar="{{ $statusTranslations[$user->status] ?? $user->status }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt data-en="Account Created:" data-ar="تاريخ إنشاء الحساب:">Account Created:</dt>
                        <dd>
                            @if($user->created_at)
                                <span data-en="{{ $user->created_at->format('d M Y') }}"
                                      data-ar="{{ $user->created_at->copy()->locale('ar')->translatedFormat('d F Y') }}">
                                    {{ $user->created_at->format('d M Y') }}
                                </span>
                            @endif
                        </dd>
                    </div>
                </dl>

                <div class="vk-member-strip" aria-hidden="true"></div>
            </section>

        </div>
    </div>

    <div class="vk-body vk-profile-forms">

        {{-- Personal Information --}}
        <section class="vk-panel">
            <div class="vk-panel-head">
                <span class="vk-panel-icon vk-tone-sky" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M4 21a8 7 0 0 1 16 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </span>
                <h2 data-en="Personal Information" data-ar="المعلومات الشخصية">Personal Information</h2>
            </div>

            <form action="{{ route('visitor.profile.update') }}"
                  method="POST"
                  class="vk-form">
                @csrf
                @method('PUT')

                <label class="vk-field" for="name">
                    <span data-en="Full Name" data-ar="الاسم الكامل">Full Name</span>
                    <input type="text"
                           id="name"
                           name="name"
                           dir="auto"
                           value="{{ old('name', $user->name) }}"
                           required>
                </label>

                <label class="vk-field" for="email">
                    <span data-en="Email Address" data-ar="البريد الإلكتروني">Email Address</span>
                    <input type="email"
                           id="email"
                           name="email"
                           dir="ltr"
                           value="{{ old('email', $user->email) }}"
                           required>
                </label>

                <label class="vk-field" for="phone">
                    <span data-en="Phone Number" data-ar="رقم الهاتف">Phone Number</span>
                    <input type="tel"
                           id="phone"
                           name="phone"
                           dir="ltr"
                           value="{{ old('phone', $user->phone) }}">
                </label>

                <button type="submit"
                        class="vk-btn vk-btn--ink"
                        data-en="Save Changes"
                        data-ar="حفظ التعديلات">
                    Save Changes
                </button>
            </form>
        </section>

        {{-- Change Password --}}
        <section class="vk-panel">
            <div class="vk-panel-head">
                <span class="vk-panel-icon vk-tone-sun" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3" fill="none" stroke="currentColor" stroke-width="2"/></svg>
                </span>
                <h2 data-en="Change Password" data-ar="تغيير كلمة المرور">Change Password</h2>
            </div>

            <form action="{{ route('visitor.profile.password') }}"
                  method="POST"
                  class="vk-form">
                @csrf
                @method('PUT')

                <label class="vk-field" for="current_password">
                    <span data-en="Current Password" data-ar="كلمة المرور الحالية">Current Password</span>
                    <input type="password"
                           id="current_password"
                           name="current_password"
                           autocomplete="current-password"
                           required>
                </label>

                <label class="vk-field" for="password">
                    <span data-en="New Password" data-ar="كلمة المرور الجديدة">New Password</span>
                    <input type="password"
                           id="password"
                           name="password"
                           autocomplete="new-password"
                           minlength="8"
                           required>
                </label>

                <label class="vk-field" for="password_confirmation">
                    <span data-en="Confirm New Password" data-ar="تأكيد كلمة المرور الجديدة">Confirm New Password</span>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           autocomplete="new-password"
                           minlength="8"
                           required>
                </label>

                <button type="submit"
                        class="vk-btn vk-btn--ink"
                        data-en="Update Password"
                        data-ar="تحديث كلمة المرور">
                    Update Password
                </button>
            </form>
        </section>

    </div>

</div>

@endsection
