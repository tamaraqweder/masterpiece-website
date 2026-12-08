@extends('layouts.dashboard')

@section('title', 'Staff Details')

@section('content')

<div class="staff-page">

    <div class="nx-page-header">
        <h1>Staff Details</h1>
        <p>View staff account information.</p>
    </div>

    <a href="{{ route('admin.staff.index') }}"
       class="admin-action-btn action-view">
        Back to Staff Requests
    </a>

    <div class="admin-details-card">

        <div class="admin-details-header">

            <div class="staff-avatar">
                {{ strtoupper(substr($staff->name, 0, 1)) }}
            </div>

            <div>
                <h2>{{ $staff->name }}</h2>

                <span class="staff-status status-{{ $staff->status }}">
                    {{ ucfirst($staff->status) }}
                </span>
            </div>

        </div>

        <div class="admin-details-grid">

            <div class="admin-detail-item">
                <label>Full Name</label>
                <strong>{{ $staff->name }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Email Address</label>
                <strong>{{ $staff->email }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Phone Number</label>
                <strong>{{ $staff->phone ?: 'Not provided' }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Role</label>
                <strong>{{ ucfirst($staff->role) }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Registration Date</label>
                <strong>{{ $staff->created_at->format('Y-m-d H:i') }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Account Status</label>
                <strong>{{ ucfirst($staff->status) }}</strong>
            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/staff-requests.css') }}">
@endpush
