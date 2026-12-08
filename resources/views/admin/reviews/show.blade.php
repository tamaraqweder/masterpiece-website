@extends('layouts.dashboard')

@section('title', 'Review Details')

@section('content')

<div class="staff-page reviews-page">

    <div class="nx-page-header">
        <h1>Review Details</h1>
        <p>View complete visitor feedback.</p>
    </div>

    <a href="{{ route('admin.reviews.index', ['status' => $review->approval_status]) }}"
       class="admin-action-btn action-view">
        Back to Reviews
    </a>

    <div class="admin-details-card">

        <div class="admin-details-header">

            <div class="staff-avatar">
                {{ mb_strtoupper(mb_substr($review->user?->name ?? '?', 0, 1)) }}
            </div>

            <div>
                <h2>{{ $review->user?->name ?? 'Unknown Visitor' }}</h2>

                <span class="staff-status status-{{ $review->approval_status === 'approved' ? 'active' : $review->approval_status }}">
                    {{ ucfirst($review->approval_status) }}
                </span>
            </div>

        </div>

        <div class="admin-details-grid">

            <div class="admin-detail-item">
                <label>Visitor</label>
                <strong>{{ $review->user?->name ?? 'Not available' }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Booking Number</label>
                <strong>{{ $review->booking?->booking_number ?? '#' . $review->booking_id }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Rating</label>

                <strong class="review-stars">
                    {{ str_repeat('★', $review->rating) }}
                    ({{ $review->rating }}/5)
                </strong>
            </div>

            <div class="admin-detail-item">
                <label>Status</label>
                <strong>{{ ucfirst($review->approval_status) }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Review Date</label>
                <strong>{{ $review->review_date?->format('Y-m-d') ?? 'Not available' }}</strong>
            </div>

            <div class="admin-detail-item">
                <label>Reviewed By</label>
                <strong>{{ $review->admin?->name ?? 'Not reviewed yet' }}</strong>
            </div>

            <div class="admin-detail-item review-full-comment">
                <label>Visitor Comment</label>
                <strong>{{ $review->review_comment ?: 'No comment provided' }}</strong>
            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/staff-requests.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/reviews.css') }}">
@endpush