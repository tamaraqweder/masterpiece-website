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
            <th>Points</th>
            <th>Type</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        @forelse($rewards as $reward)

            <tr>

                <td>
                    <div class="reward-info">

                        <img
                            src="{{ $reward->image ? asset('storage/' . $reward->image) : asset('images/rewards/default-reward.svg') }}"
                            alt="{{ $reward->name }}"
                            class="reward-image"
                            onerror="this.onerror=null;this.src='{{ asset('images/rewards/default-reward.svg') }}';">

                        <strong>{{ $reward->name }}</strong>

                    </div>
                </td>

                <td>
                    <span class="reward-points">
                        {{ $reward->required_points }}
                    </span>
                </td>

                <td>
                    {{ ucfirst($reward->reward_type) }}
                </td>

                <td>
                    <span class="staff-status {{ $reward->is_active ? 'status-active' : 'status-inactive' }}">
                        {{ $reward->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>

                <td>

                    <div class="staff-actions">

                        <a href="{{ route('admin.rewards.show', $reward->id) }}"
                           class="reward-view-btn">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>

                            View
                        </a>

                        <button type="button"
                                class="reward-edit-btn"
                                onclick="document.getElementById('editReward{{ $reward->id }}').showModal()">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 aria-hidden="true">
                                <path d="m16 3 5 5L9 20l-6 1 1-6zM13 6l5 5"/>
                            </svg>

                            Edit
                        </button>

                        <form method="POST"
                              action="{{ route('admin.rewards.status', $reward->id) }}">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="reward-status-btn {{ $reward->is_active ? 'reward-deactivate' : 'reward-activate' }}">

                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.7"
                                     aria-hidden="true">
                                    <path d="M12 2v10M6 5a9 9 0 1 0 12 0"/>
                                </svg>

                                {{ $reward->is_active ? 'Deactivate' : 'Activate' }}

                            </button>

                        </form>

                        <form method="POST"
                              action="{{ route('admin.rewards.destroy', $reward->id) }}"
                              onsubmit="return confirm('Are you sure you want to delete this reward?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="reward-delete-btn">

                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.7"
                                     aria-hidden="true">
                                    <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/>
                                </svg>

                                Delete

                            </button>

                        </form>

                    </div>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="5" class="reward-empty">
                    No rewards found.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

        </div>

        {{-- Pagination --}}

        <x-pagination.admin :paginator="$rewards" />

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