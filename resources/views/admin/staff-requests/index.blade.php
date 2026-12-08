
@extends('layouts.dashboard')

@section('title', 'Staff Requests')

@section('content')

<div class="staff-page">
    @if (session('success'))
    <div class="staff-success">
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

    <div class="staff-filter-group">
    <label for="staff-per-page">Show Entries</label>

    <select name="per_page" id="staff-per-page">
        @foreach ([5, 10, 25, 50] as $size)
            <option value="{{ $size }}"
                @selected($staff->perPage() == $size)>
                {{ $size }}
            </option>
        @endforeach
    </select>
</div>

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
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Created At</th>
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

                            <td>{{ $user->phone ?? '-' }}</td>

                            <td>
                                <span class="staff-status status-{{ $user->status }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>

                            <td>
                                {{ $user->created_at->format('Y-m-d') }}
                            </td>

                          <td>
    @if ($user->status == 'pending')

        <div class="staff-actions">

            <form method="POST"
                action="{{ route('admin.staff.approve', $user->id) }}">

                @csrf
                @method('PATCH')

                <button type="submit" class="staff-approve">
                    Approve
                </button>

            </form>

            <form method="POST"
                action="{{ route('admin.staff.reject', $user->id) }}">

                @csrf
                @method('PATCH')

                <button type="submit" class="staff-reject">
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
                            <td colspan="6" class="staff-empty">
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
<link rel="stylesheet" href="{{ asset('css/admin/pagination.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin/auto-filters.js') }}" defer></script>
    <script src="{{ asset('js/admin/staff-requests.js') }}" defer></script>
@endpush