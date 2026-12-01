@extends('layouts.dashboard')

@section('title', 'Manage Reviews')

@section('content')

<div class="staff-page reviews-page">

    @if (session('success'))
        <div class="staff-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Page Header --}}
    <div class="nx-page-header">
        <h1>Manage Reviews</h1>
        <p>Review and manage visitor feedback.</p>
    </div>

    {{-- Statistics --}}
    <div class="staff-stats">

        <div class="staff-stat-card stat-total">
            <p>Total Reviews</p>
            <h2>
                {{ $pendingCount + $approvedCount + $rejectedCount }}
            </h2>
        </div>

        <div class="staff-stat-card stat-pending">
            <p>Pending Reviews</p>
            <h2>{{ $pendingCount }}</h2>
        </div>

        <div class="staff-stat-card stat-approved">
            <p>Approved Reviews</p>
            <h2>{{ $approvedCount }}</h2>
        </div>

        <div class="staff-stat-card stat-rejected">
            <p>Rejected Reviews</p>
            <h2>{{ $rejectedCount }}</h2>
        </div>

    </div>

    {{-- Reviews Panel --}}
    <div class="staff-panel">

        <div class="staff-panel-header">

            <div>
                <h3>Visitor Reviews</h3>
                <p>Approve or reject visitor feedback.</p>
            </div>

            <span class="staff-total">
                {{ $reviews->total() }} Reviews
            </span>

        </div>

        {{-- Filters --}}
        <form method="GET"
              action="{{ route('admin.reviews.index') }}"
              class="staff-filters">

            <div class="staff-filter-group">

                <label>Status</label>

                <select name="status">

                    <option value="pending"
                        @selected($status == 'pending')>
                        Pending
                    </option>

                    <option value="approved"
                        @selected($status == 'approved')>
                        Approved
                    </option>

                    <option value="rejected"
                        @selected($status == 'rejected')>
                        Rejected
                    </option>

                </select>

            </div>

            <button type="submit" class="staff-filter-btn">
                Apply
            </button>

            <a href="{{ route('admin.reviews.index') }}"
               class="staff-reset-btn">
                Reset
            </a>

        </form>

        {{-- Reviews Table --}}
        <div class="staff-table-wrapper">

            <table class="staff-table">

                <thead>
                    <tr>
                        <th>Visitor</th>
                        <th>Booking</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Reviewed By</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($reviews as $review)

                        <tr>

                            {{-- Visitor --}}
                            <td>
                                <div class="staff-name">

                                    <div class="staff-avatar">
                                        {{ mb_strtoupper(mb_substr($review->user?->name ?? '?', 0, 1)) }}
                                    </div>

                                    <strong>
                                        {{ $review->user?->name ?? '-' }}
                                    </strong>

                                </div>
                            </td>

                            {{-- Booking --}}
                            <td>
                                #{{ $review->booking_id }}
                            </td>

                            {{-- Rating --}}
                            <td>
                                <span class="review-stars">
                                    {{ str_repeat('★', $review->rating) }}
                                </span>
                            </td>

                            {{-- Comment --}}
                            <td class="review-comment">
                                {{ $review->review_comment ?? '-' }}
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="staff-status status-{{ $review->approval_status == 'approved' ? 'active' : $review->approval_status }}">

                                    {{ ucfirst($review->approval_status) }}

                                </span>
                            </td>

                            {{-- Date --}}
                            <td class="review-date">
                                {{ $review->review_date?->format('Y-m-d') ?? '-' }}
                            </td>

                            {{-- Admin --}}
                            <td>
                                {{ $review->admin?->name ?? '-' }}
                            </td>

                            {{-- Actions --}}
                            <td>

                                @if ($review->approval_status == 'pending')

                                    <div class="staff-actions">

                                        <form method="POST"
                                              action="{{ route('admin.reviews.approve', $review->id) }}">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="staff-approve">
                                                Approve
                                            </button>

                                        </form>

                                        <form method="POST"
                                              action="{{ route('admin.reviews.reject', $review->id) }}">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="staff-reject">
                                                Reject
                                            </button>

                                        </form>

                                    </div>

                                @else

                                    <span class="staff-no-action">-</span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="staff-empty">
                                No reviews found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="reviews-pagination">

            <span class="pagination-info">
                Showing {{ $reviews->firstItem() ?? 0 }}
                to {{ $reviews->lastItem() ?? 0 }}
                of {{ $reviews->total() }} reviews
            </span>

            <div class="pagination-buttons">

                @if ($reviews->onFirstPage())

                    <span class="pagination-disabled">
                        Previous
                    </span>

                @else

                    <a href="{{ $reviews->previousPageUrl() }}">
                        Previous
                    </a>

                @endif

                <span class="pagination-current">
                    {{ $reviews->currentPage() }}
                    /
                    {{ $reviews->lastPage() }}
                </span>

                @if ($reviews->hasMorePages())

                    <a href="{{ $reviews->nextPageUrl() }}">
                        Next
                    </a>

                @else

                    <span class="pagination-disabled">
                        Next
                    </span>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('css/admin/staff-requests.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/admin/reviews.css') }}">

@endpush