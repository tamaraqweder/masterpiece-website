@extends('layouts.dashboard')

@section('title', 'Manage Rewards')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/rewards.css') }}">
@endpush

@section('content')

<div class="staff-page rewards-page">

    <div class="rewards-header">
        <div class="nx-page-header">
            <h1>Manage Rewards</h1>
            <p>Manage digital adventure passport rewards.</p>
        </div>

        <button type="button" class="reward-add-btn"
            onclick="document.getElementById('addRewardModal').showModal()">
            + Add Reward
        </button>
    </div>

    @if(session('success'))
        <div class="reward-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="reward-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="reward-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Statistics --}}

    <div class="staff-stats">

        <div class="reward-stat">
            <p>Total Rewards</p>
            <h2>{{ $totalRewards }}</h2>
        </div>

        <div class="reward-stat active">
            <p>Active Rewards</p>
            <h2>{{ $activeRewards }}</h2>
        </div>

        <div class="reward-stat inactive">
            <p>Inactive Rewards</p>
            <h2>{{ $inactiveRewards }}</h2>
        </div>

    </div>

    {{-- Rewards Table --}}

    <div class="staff-panel">

        <div class="staff-table-wrapper">

            <table class="staff-table">

                <thead>
                    <tr>
                        <th>Reward</th>
                        <th>Level</th>
                        <th>Points</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($rewards as $reward)

                        <tr>

                            <td>
                                <div class="reward-info">

                                    @if($reward->image)
                                        <img
                                            src="{{ asset('storage/' . $reward->image) }}"
                                            alt="{{ $reward->name }}"
                                            class="reward-image">
                                    @endif

                                    <div>
                                        <strong>{{ $reward->name }}</strong>
                                        <small>{{ $reward->description }}</small>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $reward->level }}</td>

                            <td>{{ $reward->required_points }}</td>

                            <td>{{ ucfirst($reward->reward_type) }}</td>

                            <td>{{ $reward->quantity ?? '—' }}</td>

                            <td>
                                <span class="staff-status {{ $reward->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $reward->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td>

                                <div class="staff-actions">

                                    <button type="button"
                                        class="reward-edit-btn"
                                        onclick="document.getElementById('editReward{{ $reward->id }}').showModal()">
                                        Edit
                                    </button>

                                    <form method="POST"
                                        action="{{ route('admin.rewards.status', $reward->id) }}">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="reward-status-btn">
                                            {{ $reward->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>

                                    </form>

                                    <form method="POST"
                                        action="{{ route('admin.rewards.destroy', $reward->id) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this reward?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="reward-delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="reward-empty">
                                No rewards found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}

        <div class="reward-pagination">

            <span>
                Showing {{ $rewards->firstItem() ?? 0 }}
                to {{ $rewards->lastItem() ?? 0 }}
                of {{ $rewards->total() }} rewards
            </span>

            <div class="reward-pagination-links">

                @if($rewards->onFirstPage())
                    <span class="disabled">‹</span>
                @else
                    <a href="{{ $rewards->previousPageUrl() }}">‹</a>
                @endif

                @for(
                    $page = max(1, $rewards->currentPage() - 2);
                    $page <= min($rewards->lastPage(), $rewards->currentPage() + 2);
                    $page++
                )

                    @if($page == $rewards->currentPage())
                        <span style="background:#6366f1;color:white;">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $rewards->url($page) }}">
                            {{ $page }}
                        </a>
                    @endif

                @endfor

                @if($rewards->hasMorePages())
                    <a href="{{ $rewards->nextPageUrl() }}">›</a>
                @else
                    <span class="disabled">›</span>
                @endif

            </div>

        </div>

    </div>

    {{-- Add Reward Modal --}}

    <dialog id="addRewardModal" class="reward-modal">

        <h2>Add New Reward</h2>

        <form method="POST"
            action="{{ route('admin.rewards.store') }}"
            enctype="multipart/form-data">

            @csrf

            <label>Reward Name</label>
            <input type="text" name="name" required>

            <label>Description</label>
            <textarea name="description"></textarea>

            <div class="reward-form-row">

                <div>
                    <label>Level</label>
                    <input type="number" name="level" min="1" required>
                </div>

                <div>
                    <label>Required Points</label>
                    <input type="number" name="required_points" min="1" required>
                </div>

            </div>

            <label>Reward Type</label>

            <select name="reward_type" required>
                <option value="digital">Digital</option>
                <option value="physical">Physical</option>
            </select>

            <label>Quantity</label>
            <input type="number" name="quantity" min="0">

            <label>Reward Image</label>
            <input type="file" name="image" accept="image/*">

            <div class="reward-modal-actions">

                <button type="button"
                    onclick="document.getElementById('addRewardModal').close()">
                    Cancel
                </button>

                <button type="submit" class="reward-add-btn">
                    Add Reward
                </button>

            </div>

        </form>

    </dialog>

    {{-- Edit Reward Modals --}}

    @foreach($rewards as $reward)

        <dialog id="editReward{{ $reward->id }}" class="reward-modal">

            <h2>Edit Reward</h2>

            <form method="POST"
                action="{{ route('admin.rewards.update', $reward->id) }}"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <label>Reward Name</label>

                <input type="text"
                    name="name"
                    value="{{ $reward->name }}"
                    required>

                <label>Description</label>

                <textarea name="description">{{ $reward->description }}</textarea>

                <div class="reward-form-row">

                    <div>
                        <label>Level</label>

                        <input type="number"
                            name="level"
                            value="{{ $reward->level }}"
                            min="1"
                            required>
                    </div>

                    <div>
                        <label>Required Points</label>

                        <input type="number"
                            name="required_points"
                            value="{{ $reward->required_points }}"
                            min="1"
                            required>
                    </div>

                </div>

                <label>Reward Type</label>

                <select name="reward_type" required>

                    <option value="digital"
                        @selected($reward->reward_type === 'digital')>
                        Digital
                    </option>

                    <option value="physical"
                        @selected($reward->reward_type === 'physical')>
                        Physical
                    </option>

                </select>

                <label>Quantity</label>

                <input type="number"
                    name="quantity"
                    value="{{ $reward->quantity }}"
                    min="0">

                <label>New Image</label>

                <input type="file"
                    name="image"
                    accept="image/*">

                <div class="reward-modal-actions">

                    <button type="button"
                        onclick="document.getElementById('editReward{{ $reward->id }}').close()">
                        Cancel
                    </button>

                    <button type="submit" class="reward-add-btn">
                        Save Changes
                    </button>

                </div>

            </form>

        </dialog>

    @endforeach

</div>

@endsection