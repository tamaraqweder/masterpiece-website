
@extends('layouts.visitor')

@section('title', 'My Profile')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/profile.css') }}">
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

<div class="booking-container visitor-page profile-page">

    <h1 data-en="My Profile"
        data-ar="الملف الشخصي">

        My Profile

    </h1>

    <p data-en="Manage your personal information and account security."
       data-ar="إدارة معلوماتك الشخصية وأمان حسابك.">

        Manage your personal information and account security.

    </p>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif


    {{-- Account Information --}}

    <div class="booking-card">

        <h2 data-en="Account Information"
            data-ar="معلومات الحساب">

            Account Information

        </h2>

        <p>

            <strong data-en="Account Type:"
                    data-ar="نوع الحساب:">

                Account Type:

            </strong>

            <span data-en="{{ ucfirst($user->role) }}"
                  data-ar="{{ $roleTranslations[$user->role] ?? $user->role }}">

                {{ ucfirst($user->role) }}

            </span>

        </p>

        <p>

            <strong data-en="Account Status:"
                    data-ar="حالة الحساب:">

                Account Status:

            </strong>

            <span data-en="{{ ucfirst($user->status) }}"
                  data-ar="{{ $statusTranslations[$user->status] ?? $user->status }}">

                {{ ucfirst($user->status) }}

            </span>

        </p>

        <p>

            <strong data-en="Account Created:"
                    data-ar="تاريخ إنشاء الحساب:">

                Account Created:

            </strong>

            @if($user->created_at)

                <span data-en="{{ $user->created_at->format('d M Y') }}"
                      data-ar="{{ $user->created_at->copy()->locale('ar')->translatedFormat('d F Y') }}">

                    {{ $user->created_at->format('d M Y') }}

                </span>

            @endif

        </p>

    </div>


    {{-- Personal Information --}}

    <div class="booking-card">

        <h2 data-en="Personal Information"
            data-ar="المعلومات الشخصية">

            Personal Information

        </h2>

        <form action="{{ route('visitor.profile.update') }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="name"
                       data-en="Full Name"
                       data-ar="الاسم الكامل">

                    Full Name

                </label>

                <input type="text"
                       id="name"
                       name="name"
                       dir="auto"
                       value="{{ old('name', $user->name) }}"
                       required>

            </div>

            <div class="form-group">

                <label for="email"
                       data-en="Email Address"
                       data-ar="البريد الإلكتروني">

                    Email Address

                </label>

                <input type="email"
                       id="email"
                       name="email"
                       dir="ltr"
                       value="{{ old('email', $user->email) }}"
                       required>

            </div>

            <div class="form-group">

                <label for="phone"
                       data-en="Phone Number"
                       data-ar="رقم الهاتف">

                    Phone Number

                </label>

                <input type="tel"
                       id="phone"
                       name="phone"
                       dir="ltr"
                       value="{{ old('phone', $user->phone) }}">

            </div>

            <button type="submit"
                    class="btn primary"
                    data-en="Save Changes"
                    data-ar="حفظ التعديلات">

                Save Changes

            </button>

        </form>

    </div>


    {{-- Change Password --}}

    <div class="booking-card">

        <h2 data-en="Change Password"
            data-ar="تغيير كلمة المرور">

            Change Password

        </h2>

        <form action="{{ route('visitor.profile.password') }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="current_password"
                       data-en="Current Password"
                       data-ar="كلمة المرور الحالية">

                    Current Password

                </label>

                <input type="password"
                       id="current_password"
                       name="current_password"
                       autocomplete="current-password"
                       required>

            </div>

            <div class="form-group">

                <label for="password"
                       data-en="New Password"
                       data-ar="كلمة المرور الجديدة">

                    New Password

                </label>

                <input type="password"
                       id="password"
                       name="password"
                       autocomplete="new-password"
                       minlength="8"
                       required>

            </div>

            <div class="form-group">

                <label for="password_confirmation"
                       data-en="Confirm New Password"
                       data-ar="تأكيد كلمة المرور الجديدة">

                    Confirm New Password

                </label>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       autocomplete="new-password"
                       minlength="8"
                       required>

            </div>

            <button type="submit"
                    class="btn primary"
                    data-en="Update Password"
                    data-ar="تحديث كلمة المرور">

                Update Password

            </button>

        </form>

    </div>

</div>

@endsection
