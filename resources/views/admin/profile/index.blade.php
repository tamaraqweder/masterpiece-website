@extends('layouts.dashboard')

@section('title', 'My Profile')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/profile.css') }}">
@endpush

@section('content')

<div class="profile-page">

    <div class="profile-header">
        <h1>My Profile</h1>
        <p>Manage your personal information and account security.</p>
    </div>

    @if(session('success'))
        <div class="profile-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="profile-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Profile Overview --}}

    <div class="profile-overview">

        <div class="profile-avatar">
            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
        </div>

        <div class="profile-user-info">
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>

            <span class="profile-role">
                Administrator
            </span>
        </div>

    </div>

    <div class="profile-grid">

        {{-- Personal Information --}}

        <div class="profile-panel">

            <h2>Personal Information</h2>

            <p class="profile-description">
                Update your personal details.
            </p>

            <form method="POST"
                  action="{{ route('admin.profile.update') }}">

                @csrf
                @method('PUT')

                <div class="profile-field">
                    <label for="name">Full Name</label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required>
                </div>

                <div class="profile-field">
                    <label for="email">Email Address</label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required>
                </div>

                <div class="profile-field">
                    <label for="phone">Phone Number</label>

                    <input type="tel"
                           id="phone"
                           name="phone"
                           value="{{ old('phone', $user->phone) }}">
                </div>

                <button type="submit" class="profile-save-btn">
                    Save Changes
                </button>

            </form>

        </div>

        {{-- Change Password --}}

        <div class="profile-panel">

            <h2>Change Password</h2>

            <p class="profile-description">
                Keep your account secure.
            </p>

            <form method="POST"
                  action="{{ route('admin.profile.password') }}">

                @csrf
                @method('PATCH')

                <div class="profile-field">

                    <label for="current_password">
                        Current Password
                    </label>

                    <input type="password"
                           id="current_password"
                           name="current_password"
                           autocomplete="current-password"
                           required>

                </div>

                <div class="profile-field">

                    <label for="password">
                        New Password
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           autocomplete="new-password"
                           minlength="8"
                           required>

                </div>

                <div class="profile-field">

                    <label for="password_confirmation">
                        Confirm New Password
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           autocomplete="new-password"
                           minlength="8"
                           required>

                </div>

                <button type="submit" class="profile-password-btn">
                    Update Password
                </button>

            </form>

        </div>

    </div>

</div>

@endsection