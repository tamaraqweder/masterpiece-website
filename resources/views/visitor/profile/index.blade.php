@extends('layouts.visitor')

@section('title', 'My Profile')

@section('content')

<div class="booking-container">

    <h1>My Profile</h1>

    <p>Manage your personal information and account security.</p>


    {{-- Success Message --}}

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- Validation Errors --}}

    @if($errors->any())

        <div class="alert alert-danger">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif


    {{-- Account Information --}}

    <div class="booking-card">

        <h2>Account Information</h2>

        <p>
            <strong>Account Type:</strong>
            {{ ucfirst($user->role) }}
        </p>

        <p>
            <strong>Account Status:</strong>
            {{ ucfirst($user->status) }}
        </p>

        <p>
            <strong>Member Since:</strong>
            {{ $user->created_at?->format('d M Y') }}
        </p>

    </div>


    {{-- Personal Information --}}

    <div class="booking-card">

        <h2>Personal Information</h2>

        <form action="{{ route('visitor.profile.update') }}"
              method="POST">

            @csrf
            @method('PUT')


            <div class="form-group">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >

            </div>


            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >

            </div>


            <div class="form-group">

                <label for="phone">Phone Number</label>

                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $user->phone) }}"
                >

            </div>


            <button type="submit" class="btn primary">

                Save Changes

            </button>

        </form>

    </div>


    {{-- Change Password --}}

    <div class="booking-card">

        <h2>Change Password</h2>

        <form action="{{ route('visitor.profile.password') }}"
              method="POST">

            @csrf
            @method('PUT')


            <div class="form-group">

                <label for="current_password">
                    Current Password
                </label>

                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    autocomplete="current-password"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password">
                    New Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

            </div>


            <div class="form-group">

                <label for="password_confirmation">
                    Confirm New Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    minlength="8"
                    required
                >

            </div>


            <button type="submit" class="btn primary">

                Update Password

            </button>

        </form>

    </div>

</div>

@endsection