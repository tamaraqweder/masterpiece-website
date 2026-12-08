@extends('layouts.dashboard')

@section('title', 'User Details')

@section('content')

<div class="users-page">

    <div class="nx-page-header">
        <h1>User Details</h1>
        <p>View user account information.</p>
    </div>

    <a href="{{ route('admin.users.index') }}"
       class="admin-action-btn action-view">
        Back to Users
    </a>

    <div class="admin-details-card">

        <div class="admin-details-header">

            <div class="user-avatar">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>

            <div>
                <h2>{{ $user->name }}</h2>

                <span class="user-status status-{{ $user->status }}">
                    {{ ucfirst($user->status) }}
                </span>
            </div>

        </div>

        <div class="admin-details-grid">

            <div class="admin-detail-item">
                <label>Full Name</label>
                <strong>{{ $user->name }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Email Address</label>
                <strong>{{ $user->email }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Phone Number</label>
                <strong>{{ $user->phone ?: 'Not provided' }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Role</label>
                <strong>{{ ucfirst($user->role) }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Registration Date</label>
                <strong>{{ $user->created_at?->format('Y-m-d H:i') }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Account Status</label>
                <strong>{{ ucfirst($user->status) }}</strong>
            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/users.css') }}">
@endpush