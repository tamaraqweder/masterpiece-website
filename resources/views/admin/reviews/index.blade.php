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
              class="staff-filters auto-filter-form">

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

            

            <a href="{{ route('admin.reviews.index') }}"
               class="staff-reset-btn">
                Reset
            </a>

        <input type="hidden" name="per_page" value="{{ request('per_page', 5) }}">
</form>

        {{-- Reviews Table --}}
        <div class="staff-table-wrapper">

            <table class="staff-table">

    <thead>
        <tr>
            <th>Visitor</th>
            <th>Rating</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        @forelse ($reviews as $review)

            <tr>

                <td>
                    <div class="staff-name">

                        <div class="staff-avatar">
                            {{ mb_strtoupper(mb_substr($review->user?->name ?? '?', 0, 1)) }}
                        </div>

                        <strong>
                            {{ $review->user?->name ?? 'Unknown Visitor' }}
                        </strong>

                    </div>
                </td>

                <td>
                    <span class="review-stars"
                          title="{{ $review->rating }}/5">
                        {{ str_repeat('★', $review->rating) }}
                    </span>
                </td>

                <td>
                    <span class="staff-status status-{{ $review->approval_status === 'approved' ? 'active' : $review->approval_status }}">
                        {{ ucfirst($review->approval_status) }}
                    </span>
                </td>

                <td>

                    <div class="staff-actions">

                        <a href="{{ route('admin.reviews.show', $review->id) }}"
                           class="review-view-btn">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            View
                        </a>

                        @if ($review->approval_status === 'pending')

                            <form method="POST"
                                  action="{{ route('admin.reviews.approve', $review->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit" class="staff-approve">

                                    <svg viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2"
                                         aria-hidden="true">
                                        <path d="m5 12 4 4L19 6"/>
                                    </svg>

                                    Approve
                                </button>

                            </form>

                            <form method="POST"
                                  action="{{ route('admin.reviews.reject', $review->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit" class="staff-reject">

                                    <svg viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2"
                                         aria-hidden="true">
                                        <path d="m6 6 12 12M18 6 6 18"/>
                                    </svg>

                                    Reject
                                </button>

                            </form>

                        @endif

                    </div>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="4" class="staff-empty">
                    No reviews found.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

        </div>

        {{-- Pagination --}}
        <x-pagination.admin :paginator="$reviews" />

    </div>

</div>

@endsection

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('css/admin/staff-requests.css') }}">

    <link rel="stylesheet"
          href="{{ asset('css/admin/reviews.css') }}">

@endpush