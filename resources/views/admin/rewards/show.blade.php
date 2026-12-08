@extends('layouts.dashboard')

@section('title', 'Reward Details')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/rewards.css') }}">
@endpush

@section('content')

<div class="staff-page rewards-page">

    <div class="nx-page-header">
        <h1>Reward Details</h1>
        <p>View complete reward information.</p>
    </div>

    <a href="{{ route('admin.rewards.index') }}"
       class="admin-action-btn action-view">
        Back to Rewards
    </a>

    <div class="admin-details-card">

        <div class="admin-details-header">

            <img
                src="{{ $reward->image ? asset('storage/' . $reward->image) : asset('images/rewards/default-reward.svg') }}"
                alt="{{ $reward->name }}"
                class="reward-details-image"
                onerror="this.onerror=null;this.src='{{ asset('images/rewards/default-reward.svg') }}';">

            <div>
                <h2>{{ $reward->name }}</h2>

                <span class="staff-status {{ $reward->is_active ? 'status-active' : 'status-inactive' }}">
                    {{ $reward->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

        </div>

        <div class="admin-details-grid">

            <div class="admin-detail-item">
                <label>Reward Name</label>
                <strong>{{ $reward->name }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Reward Level</label>
                <strong>{{ $reward->level }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Required Points</label>
                <strong>{{ $reward->required_points }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Reward Type</label>
                <strong>{{ ucfirst($reward->reward_type) }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Quantity</label>
                <strong>{{ $reward->quantity ?? 'Not specified' }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Status</label>
                <strong>{{ $reward->is_active ? 'Active' : 'Inactive' }}</strong>
            </div>

            <div class="admin-detail-item reward-full-description">
                <label>Description</label>
                <strong>{{ $reward->description ?: 'No description provided' }}</strong>
            </div>

        </div>

    </div>

</div>

@endsection