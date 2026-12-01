@extends('layouts.dashboard')

@section('title', 'AI Campaign Studio')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/campaigns.css') }}">
@endpush

@section('content')

<div class="campaigns-page">

    <div class="campaigns-header">

        <div class="nx-page-header">
            <h1>AI Campaign Studio</h1>
            <p>Create and manage creative museum marketing campaigns.</p>
        </div>

        <button type="button"
                class="campaign-add-btn"
                onclick="document.getElementById('createCampaignModal').showModal()">
            + Create Campaign
        </button>

    </div>

    @if(session('success'))
        <div class="campaign-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="campaign-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="campaign-alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Statistics --}}

    <div class="campaigns-stats">

        <div class="campaign-stat stat-total">
            <p>Total Campaigns</p>
            <h2>{{ $totalCampaigns }}</h2>
        </div>

        <div class="campaign-stat stat-active">
            <p>Active Campaigns</p>
            <h2>{{ $activeCampaigns }}</h2>
        </div>

        <div class="campaign-stat stat-draft">
            <p>Draft Campaigns</p>
            <h2>{{ $draftCampaigns }}</h2>
        </div>

    </div>

    {{-- Campaigns Table --}}

    <div class="campaign-panel">

        <div class="campaign-panel-header">
            <h2>All Campaigns</h2>
            <p>Manage and generate AI marketing content.</p>
        </div>

        <div class="campaign-table-wrapper">

            <table class="campaign-table">

                <thead>
                    <tr>
                        <th>Campaign</th>
                        <th>Goal</th>
                        <th>Language</th>
                        <th>Status</th>
                        <th>Visits</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($campaigns as $campaign)

                        <tr>

                            <td>
                                <div class="campaign-info">

                                    @if($campaign->poster_image)
                                        <img
                                            src="{{ asset('storage/' . $campaign->poster_image) }}"
                                            alt="{{ $campaign->title }}"
                                            class="campaign-thumbnail">
                                    @else
                                        <div class="campaign-placeholder">
                                            AI
                                        </div>
                                    @endif

                                    <div>
                                        <strong>{{ $campaign->title }}</strong>
                                        <small>
                                            {{ $campaign->target_audience ?? 'General audience' }}
                                        </small>
                                    </div>

                                </div>
                            </td>

                            <td>{{ $campaign->campaign_goal }}</td>

                            <td>
                                {{ match($campaign->content_language) {
                                    'ar' => 'Arabic',
                                    'en' => 'English',
                                    'both' => 'Arabic & English',
                                    default => 'English'
                                } }}
                            </td>

                            <td>
                                <span class="campaign-status {{ $campaign->status }}">
                                    {{ ucfirst($campaign->status) }}
                                </span>
                            </td>

                            <td>{{ $campaign->visit_count }}</td>

                            <td>
                                {{ $campaign->created_at->format('M d, Y') }}
                            </td>

                            <td>

                                <div class="campaign-actions">

                                    <a href="{{ route('admin.campaigns.show', $campaign->id) }}"
                                       class="campaign-view-btn">
                                        Open Studio
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.campaigns.status', $campaign->id) }}">

                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                                class="campaign-status-select"
                                                onchange="this.form.submit()">

                                            @foreach(['draft', 'active', 'completed', 'archived'] as $status)

                                                <option value="{{ $status }}"
                                                    @selected($campaign->status === $status)>

                                                    {{ ucfirst($status) }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </form>

                                    <form method="POST"
                                          action="{{ route('admin.campaigns.destroy', $campaign->id) }}"
                                          onsubmit="return confirm('Delete this campaign?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="campaign-delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="campaign-empty">

                                <h3>No campaigns yet</h3>

                                <p>Create your first AI marketing campaign.</p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="campaign-pagination">
            {{ $campaigns->links() }}
        </div>

    </div>

    {{-- Create Campaign Modal --}}

    <dialog id="createCampaignModal" class="campaign-modal">

        <div class="campaign-modal-header">

            <div>
                <h2>Create New Campaign</h2>
                <p>Tell AI about your marketing campaign.</p>
            </div>

            <button type="button"
                    class="campaign-close-btn"
                    onclick="document.getElementById('createCampaignModal').close()">
                &times;
            </button>

        </div>

        <form method="POST"
              action="{{ route('admin.campaigns.store') }}">

            @csrf

            <div class="campaign-form">

                <div class="campaign-field">
                    <label>Campaign Title *</label>

                    <input type="text"
                           name="title"
                           value="{{ old('title') }}"
                           placeholder="Little Scientists"
                           required>
                </div>

                <div class="campaign-field">
                    <label>Campaign Goal *</label>

                    <input type="text"
                           name="campaign_goal"
                           value="{{ old('campaign_goal') }}"
                           placeholder="Encourage families to visit the museum"
                           required>
                </div>

                <div class="campaign-field">
                    <label>Target Audience</label>

                    <input type="text"
                           name="target_audience"
                           value="{{ old('target_audience') }}"
                           placeholder="Children and families">
                </div>

                <div class="campaign-field">
                    <label>Description</label>

                    <textarea name="description"
                              rows="4"
                              placeholder="Describe your campaign...">{{ old('description') }}</textarea>
                </div>

                <div class="campaign-form-grid">

                    <div class="campaign-field">

                        <label>Content Language *</label>

                        <select name="content_language" required>

                            <option value="en" @selected(old('content_language') === 'en')>
                                English
                            </option>

                            <option value="ar" @selected(old('content_language') === 'ar')>
                                Arabic
                            </option>

                            <option value="both" @selected(old('content_language') === 'both')>
                                Arabic & English
                            </option>

                        </select>

                    </div>

                    <div class="campaign-field">

                        <label>Content Style</label>

                        <select name="content_style">

                            @foreach(['Fun and creative', 'Educational', 'Professional', 'Friendly', 'Inspirational'] as $style)

                                <option value="{{ $style }}"
                                    @selected(old('content_style') === $style)>
                                    {{ $style }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="campaign-field">
                        <label>Start Date</label>

                        <input type="date"
                               name="start_date"
                               value="{{ old('start_date') }}">
                    </div>

                    <div class="campaign-field">
                        <label>End Date</label>

                        <input type="date"
                               name="end_date"
                               value="{{ old('end_date') }}">
                    </div>

                </div>

            </div>

            <div class="campaign-modal-footer">

                <button type="button"
                        class="campaign-cancel-btn"
                        onclick="document.getElementById('createCampaignModal').close()">
                    Cancel
                </button>

                <button type="submit" class="campaign-add-btn">
                    Create Campaign
                </button>

            </div>

        </form>

    </dialog>

</div>

@if($errors->any() && old('title') !== null)
    @push('scripts')
        <script>
            document.getElementById('createCampaignModal').showModal();
        </script>
    @endpush
@endif

@endsection
