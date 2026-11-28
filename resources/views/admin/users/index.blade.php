@extends('layouts.dashboard')

@section('title', 'Manage Users')

@section('content')

<div class="users-page">

    <div class="nx-page-header">
        <h1>Manage Users</h1>
        <p>Manage visitors and staff accounts.</p>
    </div>

    <div class="users-panel" id="usersPanel">

        @if(session('success'))
            <p class="users-success" role="status">
                {{ session('success') }}
            </p>
        @endif

        <form method="GET"
              action="{{ route('admin.users.index') }}"
              id="filterForm"
              class="users-filters">

            <div class="filter-field">
                <label for="search">Search</label>
                <input type="search"
                       id="search"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search by name">
            </div>

            <div class="filter-field">
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="">All Roles</option>
                    <option value="visitor" @selected($role === 'visitor')>
                        Visitor
                    </option>
                    <option value="staff" @selected($role === 'staff')>
                        Staff
                    </option>
                </select>
            </div>

            <div class="filter-field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All Statuses</option>
                    <option value="active" @selected($status === 'active')>
                        Active
                    </option>
                    <option value="pending" @selected($status === 'pending')>
                        Pending
                    </option>
                    <option value="rejected" @selected($status === 'rejected')>
                        Rejected
                    </option>
                    <option value="inactive" @selected($status === 'inactive')>
                        Inactive
                    </option>
                </select>
            </div>

            <div class="filter-field">
                <label for="sortBy">Sort By</label>
                <select id="sortBy" name="sortBy">
                    <option value="created_at" @selected($sortBy === 'created_at')>
                        Created Date
                    </option>
                    <option value="name" @selected($sortBy === 'name')>
                        Name
                    </option>
                </select>
            </div>

            <div class="filter-field">
                <label for="sortDirection">Direction</label>
                <select id="sortDirection" name="sortDirection">
                    <option value="desc" @selected($sortDirection === 'desc')>
                        Descending
                    </option>
                    <option value="asc" @selected($sortDirection === 'asc')>
                        Ascending
                    </option>
                </select>
            </div>

            <button type="submit" class="apply-btn">
                Apply
            </button>

            <a href="{{ route('admin.users.index') }}" class="reset-btn">
                Reset
            </a>

        </form>

        <div class="users-table-wrapper">

            <table class="users-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="usersTable">

                    @forelse($users as $user)

                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>

                            <td>
                                <span class="user-role">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>
                                <span class="user-status status-{{ $user->status }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>

                            <td>{{ $user->created_at?->format('Y-m-d') }}</td>

                            <td>
                                <form method="POST"
                                      class="delete-user-form"
                                      action="{{ route('admin.users.destroy', $user->id) }}">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">No users found.</td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="users-pagination">

            <span id="paginationInfo">
                Showing {{ $users->firstItem() ?? 0 }}
                - {{ $users->lastItem() ?? 0 }}
                of {{ $users->total() }} users
            </span>

            <div id="paginationLinks">

                @if(!$users->onFirstPage())
                    <a href="{{ $users->previousPageUrl() }}">Previous</a>
                @endif

                @for(
                    $page = max(1, $users->currentPage() - 2);
                    $page <= min($users->lastPage(), $users->currentPage() + 2);
                    $page++
                )
                    <a href="{{ $users->url($page) }}"
                       class="{{ $page === $users->currentPage() ? 'active' : '' }}">
                        {{ $page }}
                    </a>
                @endfor

                @if($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}">Next</a>
                @endif

            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/users.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin/users.js') }}" defer></script>
@endpush