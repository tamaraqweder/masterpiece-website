@extends('layouts.staff')

@section('title', 'My Profile')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/staff/profile.css') }}">
@endpush

@section('content')

<div class="profile-page">

    <div class="page-heading">
        <div>
            <span class="eyebrow">STAFF PORTAL</span>
            <h1>My Profile</h1>
            <p>Manage your personal information and account security.</p>
        </div>
    </div>


    {{-- Messages --}}

    @if(session('success'))

        <div class="profile-alert success">
            {{ session('success') }}
        </div>

    @endif

    @if($errors->any())

        <div class="profile-alert error">

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach

        </div>

    @endif


    {{-- Profile Header --}}

    <div class="profile-header">

        <div class="profile-avatar">

            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}

        </div>

        <div class="profile-identity">

            <span class="profile-role">STAFF MEMBER</span>

            <h2>{{ $user->name }}</h2>

            <p>{{ $user->email }}</p>

        </div>

        <div class="account-status">

            <span class="status-dot"></span>

            {{ ucfirst($user->status) }} Account

        </div>

    </div>


    <div class="profile-grid">

        {{-- Personal Information --}}

        <section class="profile-card">

            <div class="profile-card-heading">

                <div class="profile-icon yellow">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="12" cy="8" r="4"/>

                        <path d="M4 21v-2a8 8 0 0116 0v2"/>

                    </svg>

                </div>

                <div>

                    <h2>Personal Information</h2>

                    <p>Update your account details.</p>

                </div>

            </div>


            <form method="POST"
                  action="{{ route('staff.profile.update') }}"
                  class="profile-form">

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
                           value="{{ old('phone', $user->phone) }}"
                           placeholder="Enter phone number">

                </div>


                <button type="submit" class="profile-button">

                    Save Changes

                </button>

            </form>

        </section>


        {{-- Change Password --}}

        <section class="profile-card">

            <div class="profile-card-heading">

                <div class="profile-icon sky">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <rect x="4" y="10"
                              width="16" height="11" rx="2"/>

                        <path d="M8 10V6a4 4 0 018 0v4"/>

                        <circle cx="12" cy="15" r="1"/>

                        <path d="M12 16v2"/>

                    </svg>

                </div>

                <div>

                    <h2>Change Password</h2>

                    <p>Keep your account secure.</p>

                </div>

            </div>


            <form method="POST"
                  action="{{ route('staff.profile.password') }}"
                  class="profile-form">

                @csrf
                @method('PUT')


                <div class="profile-field">

                    <label for="current_password">
                        Current Password
                    </label>

                    <input type="password"
                           id="current_password"
                           name="current_password"
                           autocomplete="current-password"
                           placeholder="Enter current password"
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
                           placeholder="At least 8 characters"
                           minlength="8"
                           required>

                </div>


                <div class="profile-field">

                    <label for="password_confirmation">
                        Confirm Password
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           autocomplete="new-password"
                           placeholder="Confirm new password"
                           minlength="8"
                           required>

                </div>


                <button type="submit" class="profile-button">

                    Update Password

                </button>

            </form>

        </section>

    </div>

</div>

@endsection