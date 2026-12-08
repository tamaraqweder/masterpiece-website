
@extends('layouts.dashboard')

@section('title', 'Staff Requests')

@section('content')

<div class="staff-page">
    @if(session('success'))
    <div data-cmj-popup="success" hidden>
        {{ session('success') }}
    </div>
@endif

    {{-- Page Header --}}
    <div class="nx-page-header">
        <h1>Staff Requests</h1>
        <p>Review and manage staff registration requests.</p>
    </div>


    <div class="staff-stats">

    <div class="staff-stat-card stat-total">
        <p>Total Staff</p>
        <h2>{{ $totalStaff }}</h2>
    </div>

    <div class="staff-stat-card stat-pending">
        <p>Pending Requests</p>
        <h2>{{ $pendingStaff }}</h2>
    </div>

    <div class="staff-stat-card stat-approved">
        <p>Approved Staff</p>
        <h2>{{ $approvedStaff }}</h2>
    </div>

    <div class="staff-stat-card stat-rejected">
        <p>Rejected Requests</p>
        <h2>{{ $rejectedStaff }}</h2>
    </div>

</div>
    {{-- Staff Table --}}
    <div class="staff-panel">

        <div class="staff-panel-header">
            <div>
                <h3>All Staff Members</h3>
                <p>Review staff accounts and their approval status.</p>
            </div>

            <span class="staff-total">
                {{ $staff->total() }} Staff Members
            </span>
        </div>

        <form method="GET"
      action="{{ route('admin.staff.index') }}"
      class="staff-filters auto-filter-form">

    <div class="staff-filter-group">
        <label>Search</label>

        <input type="text"
               name="search"
               placeholder="Search by name"
               value="{{ $search }}">
    </div>

    <div class="staff-filter-group">
        <label>Status</label>

        <select name="status">
            <option value="">All Statuses</option>

            <option value="pending" @selected($status == 'pending')>
                Pending
            </option>

            <option value="active" @selected($status == 'active')>
                Active
            </option>

            <option value="rejected" @selected($status == 'rejected')>
                Rejected
            </option>

            <option value="inactive" @selected($status == 'inactive')>
                Inactive
            </option>
        </select>
    </div>

    <div class="staff-filter-group">
        <label>Sort By</label>

        <select name="sortDirection">
            <option value="desc" @selected($sortDirection == 'desc')>
                Newest First
            </option>

            <option value="asc" @selected($sortDirection == 'asc')>
                Oldest First
            </option>
        </select>
    </div>

    <input type="hidden" name="per_page" value="{{ $staff->perPage() }}">

    <a href="{{ route('admin.staff.index') }}"
       class="staff-reset-btn">
        Reset
    </a>

</form>

        <div class="staff-table-wrapper">

            <table class="staff-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        
                        <th>Status</th>
                        
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($staff as $user)

                        <tr>

                            <td>
                                <div class="staff-name">
                                    <div class="staff-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <strong>{{ $user->name }}</strong>
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            

                            <td>
                                <span class="staff-status status-{{ $user->status }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>

                            

                          <td>
    <div class="admin-actions">

        <a href="{{ route('admin.staff.show', $user->id) }}"
           class="admin-action-btn action-view" title="View Details" aria-label="View Details">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
            View
        </a>

        @if($user->status == 'pending')

            <form method="POST"
                  action="{{ route('admin.staff.approve', $user->id) }}">

                @csrf
                @method('PATCH')

                <button type="submit"
                        class="admin-action-btn action-approve"
       title="Approve Staff" aria-label="Approve Staff">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="m5 12 4 4L19 6"/>
    </svg>
                </button>

            </form>

            <form method="POST"
                  action="{{ route('admin.staff.reject', $user->id) }}">

                @csrf
                @method('PATCH')

                <button type="submit"
                        class="admin-action-btn action-reject"
       title="Reject Staff" aria-label="Reject Staff">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <path d="m6 6 12 12M18 6 6 18"/>
    </svg>
                </button>

            </form>

        @endif

    </div>
</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="staff-empty">
                                No staff members found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="staff-pagination">
            <x-pagination.admin :paginator="$staff" />
        </div>

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/staff-requests.css') }}">

@endpush

@push('scripts')
    
    <script src="{{ asset('js/admin/staff-requests.js') }}" defer></script>
@endpush