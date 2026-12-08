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
              class="users-filters auto-filter-form">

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

            

            <a href="{{ route('admin.users.index') }}" class="reset-btn">
                Reset
            </a>

        <input type="hidden" name="per_page" value="{{ request('per_page', 5) }}">
</form>

        <div class="users-table-wrapper">

            <table class="users-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        
                        <th>Role</th>
                        <th>Status</th>
                        
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="usersTable">

                    @forelse($users as $user)

                        <tr>
                            <td>
    <div class="user-name">
        <div class="user-avatar">
            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
        </div>
        <strong>{{ $user->name }}</strong>
    </div>
</td>
                            <td>{{ $user->email }}</td>
                            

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

                            

                            <td>
    <div class="admin-actions">

        <a href="{{ route('admin.users.show', $user->id) }}"
           class="admin-action-btn action-view"
           title="View User" aria-label="View User">

            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>

            View
        </a>

        <form method="POST"
                                      class="delete-user-form"
                                      action="{{ route('admin.users.destroy', $user->id) }}">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn admin-action-btn action-delete"
       title="Delete User" aria-label="Delete User">

    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M3 6h18M8 6V4h8v2M5 6l1 14h12l1-14M10 10v6M14 10v6"/>
    </svg>
                                    </button>

                                </form>

    </div>
</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">No users found.</td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <x-pagination.admin :paginator="$users" />

    </div>

</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/users.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin/users.js') }}" defer></script>
@endpush