@extends('layouts.dashboard')

@section('title', 'Campaign Studio')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/campaigns.css') }}">
@endpush

@section('content')

<div class="campaigns-page studio-page">

    {{-- Page Header --}}

    <div class="campaigns-header">

        <div class="nx-page-header">

            <a href="{{ route('admin.campaigns.index') }}"
               class="campaign-back-link">
                &larr; Back to Campaigns
            </a>

            <h1>{{ $campaign->title }}</h1>

            <p>Generate, review and approve AI marketing content.</p>

        </div>

        <span class="campaign-status {{ $campaign->status }}">
            {{ ucfirst($campaign->status) }}
        </span>

    </div>

    {{-- Messages --}}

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

    {{-- Campaign Information --}}

    <div class="campaign-panel">

        <div class="campaign-panel-header studio-section-header">

            <div>
                <h2>Campaign Information</h2>
                <p>Information used to generate AI content.</p>
            </div>

            <button type="button"
                    class="campaign-view-btn"
                    onclick="document.getElementById('editCampaignModal').showModal()">
                Edit Campaign
            </button>

        </div>

        <div class="studio-info-grid">

            <div class="studio-info-item">
                <span>Campaign Title</span>
                <strong>{{ $campaign->title }}</strong>
            </div>

            <div class="studio-info-item">
                <span>Campaign Goal</span>
                <strong>{{ $campaign->campaign_goal }}</strong>
            </div>

            <div class="studio-info-item">
                <span>Target Audience</span>
                <strong>{{ $campaign->target_audience ?? 'Not specified' }}</strong>
            </div>

            <div class="studio-info-item">
                <span>Content Language</span>

                <strong>
                    {{ match($campaign->content_language) {
                        'ar' => 'Arabic',
                        'en' => 'English',
                        'both' => 'Arabic & English',
                        default => 'English'
                    } }}
                </strong>
            </div>

            <div class="studio-info-item">
                <span>Content Style</span>
                <strong>{{ $campaign->content_style ?? 'Not specified' }}</strong>
            </div>

            <div class="studio-info-item">
                <span>Start Date</span>
                <strong>{{ $campaign->start_date ?? 'Not specified' }}</strong>
            </div>

            <div class="studio-info-item">
                <span>End Date</span>
                <strong>{{ $campaign->end_date ?? 'Not specified' }}</strong>
            </div>

            <div class="studio-info-item">
                <span>Total Visits</span>
                <strong>{{ $campaign->visit_count }}</strong>
            </div>

            <div class="studio-info-item studio-full-width">
                <span>Description</span>
                <strong>{{ $campaign->description ?? 'No description' }}</strong>
            </div>

        </div>

    </div>

    {{-- AI Generation Tools --}}

    <div class="campaign-panel">

        <div class="campaign-panel-header">
            <h2>AI Generation Tools</h2>
            <p>Choose the type of marketing content you want to generate.</p>
        </div>

        <div class="studio-tools-grid">

            {{-- Caption --}}

            <div class="studio-tool-card tool-caption">

                <div class="studio-tool-icon">&#9997;</div>

                <h3>Social Media Caption</h3>

                <p>
                    Generate engaging captions, calls to action
                    and relevant hashtags.
                </p>

                <span class="studio-model">
                    Gemini 3.5 Flash Lite
                </span>

                <form method="POST"
                      class="generation-form"
                      action="{{ route('admin.campaigns.caption', $campaign->id) }}">

                    @csrf

                    <button type="submit" class="studio-generate-btn">
                        Generate Caption
                    </button>

                </form>

            </div>

            {{-- Poster --}}

            <div class="studio-tool-card tool-poster">

                <div class="studio-tool-icon">&#127912;</div>

                <h3>Campaign Poster</h3>

                <p>
                    Create unique visual artwork for museum
                    marketing campaigns.
                </p>

                <span class="studio-model">
                    FLUX.1 Schnell
                </span>

                <form method="POST"
                      class="generation-form"
                      action="{{ route('admin.campaigns.poster', $campaign->id) }}">

                    @csrf

                    <button type="submit" class="studio-generate-btn">
                        Generate Poster
                    </button>

                </form>

            </div>

            {{-- Campaign Plan --}}

            <div class="studio-tool-card tool-plan">

                <div class="studio-tool-icon">&#128203;</div>

                <h3>Marketing Campaign Plan</h3>

                <p>
                    Generate marketing objectives, content ideas,
                    publishing schedules and success metrics.
                </p>

                <span class="studio-model">
                    Gemini 3.5 Flash Lite
                </span>

                <form method="POST"
                      class="generation-form"
                      action="{{ route('admin.campaigns.plan', $campaign->id) }}">

                    @csrf

                    <button type="submit" class="studio-generate-btn">
                        Generate Plan
                    </button>

                </form>

            </div>

        </div>

    </div>

    {{-- Approved Content --}}

    @php
        $approvedContent = $campaign->ai_content ?? [];
    @endphp

    <div class="campaign-panel">

        <div class="campaign-panel-header">

            <h2>Approved Content</h2>

            <p>Final marketing content selected for this campaign.</p>

        </div>

        <div class="studio-approved-grid">

            {{-- Approved Caption --}}

            <div class="studio-result-card">

                <h3>Approved Caption</h3>

                @if(!empty($approvedContent['caption']))

                    <div class="studio-text-content" dir="auto">{{ $approvedContent['caption'] }}</div>

                    <button type="button"
                            class="campaign-view-btn"
                            onclick="copyContent(this)">
                        Copy Caption
                    </button>

                @else

                    <div class="studio-empty">
                        No approved caption yet.
                    </div>

                @endif

            </div>

            {{-- Approved Poster --}}

            <div class="studio-result-card">

                <h3>Approved Poster</h3>

                @if($campaign->poster_image)

                    <div class="studio-poster-preview">

                        <img src="{{ asset('storage/' . $campaign->poster_image) }}"
                             alt="{{ $campaign->title }}">

                        <div class="studio-poster-title" dir="auto">
                            {{ $campaign->title }}
                        </div>

                        <div class="studio-poster-footer">
                            Children's Museum Jordan
                        </div>

                    </div>

                    <a href="{{ asset('storage/' . $campaign->poster_image) }}"
                       class="campaign-view-btn"
                       download>
                        Download Artwork
                    </a>

                @else

                    <div class="studio-empty">
                        No approved poster yet.
                    </div>

                @endif

            </div>

            {{-- Approved Plan --}}

            <div class="studio-result-card studio-full-width">

                <h3>Approved Campaign Plan</h3>

                @if(!empty($approvedContent['plan']))

                    <div class="studio-text-content" dir="auto">{{ $approvedContent['plan'] }}</div>

                    <button type="button"
                            class="campaign-view-btn"
                            onclick="copyContent(this)">
                        Copy Plan
                    </button>

                @else

                    <div class="studio-empty">
                        No approved campaign plan yet.
                    </div>

                @endif

            </div>

        </div>

    </div>

    {{-- Generation History --}}

    <div class="campaign-panel">

        <div class="campaign-panel-header">

            <h2>Generation History</h2>

            <p>Review previous AI results and approve your preferred content.</p>

        </div>

        <div class="studio-history">

            @forelse($generations as $generation)

                @php
                    $data = json_decode($generation->generated_text, true);

                    $type = $data['type'] ?? 'unknown';

                    $model = $data['model'] ?? 'Unknown model';

                    $content = $data['content'] ?? '';

                    $isApproved = !empty($content) && (
                        $type === 'poster'
                            ? $campaign->poster_image === $content
                            : ($approvedContent[$type] ?? null) === $content
                    );
                @endphp

                <div class="studio-history-card">

                    <div class="studio-history-header">

                        <div>

                            <h3>
                                {{ match($type) {
                                    'caption' => 'Social Media Caption',
                                    'poster' => 'Campaign Poster',
                                    'plan' => 'Marketing Campaign Plan',
                                    default => 'AI Generation'
                                } }}
                            </h3>

                            <small>
                                {{ $model }} |
                                {{ $generation->created_at->format('M d, Y - h:i A') }}
                            </small>

                        </div>

                        @if($isApproved)

                            <span class="campaign-status active">
                                Approved
                            </span>

                        @else

                            <span class="campaign-status draft">
                                Generated
                            </span>

                        @endif

                    </div>

                    {{-- Generated Content --}}

                    @if($type === 'poster' && !empty($content))

                        <div class="studio-poster-preview">

                            <img src="{{ asset('storage/' . $content) }}"
                                 alt="Generated campaign poster"
                                 loading="lazy">

                            <div class="studio-poster-title" dir="auto">
                                {{ $campaign->title }}
                            </div>

                            <div class="studio-poster-footer">
                                Children's Museum Jordan
                            </div>

                        </div>

                    @else

                        <div class="studio-text-content" dir="auto">{{ $content }}</div>

                    @endif

                    {{-- Prompt --}}

                    <details class="studio-prompt">

                        <summary>View AI Prompt</summary>

                        <div class="studio-prompt-content">
                            {{ $generation->prompt }}
                        </div>

                    </details>

                    {{-- Actions --}}

                    <div class="studio-history-actions">

                        @if(!$isApproved && in_array($type, ['caption', 'poster', 'plan']) && !empty($content))

                            <form method="POST"
                                  action="{{ route('admin.campaigns.approve', [$campaign->id, $generation->id]) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="studio-approve-btn">
                                    Approve Content
                                </button>

                            </form>

                        @endif

                        @if($type === 'poster' && !empty($content))

                            <a href="{{ asset('storage/' . $content) }}"
                               class="campaign-view-btn"
                               download>
                                Download Artwork
                            </a>

                        @elseif(!empty($content))

                            <button type="button"
                                    class="campaign-view-btn"
                                    onclick="copyContent(this)">
                                Copy Content
                            </button>

                        @endif

                    </div>

                </div>

            @empty

                <div class="studio-empty">

                    <h3>No AI content generated yet</h3>

                    <p>Use the AI generation tools above to get started.</p>

                </div>

            @endforelse

        </div>

        <div class="campaign-pagination">
            {{ $generations->links() }}
        </div>

    </div>

    {{-- Edit Campaign Modal --}}

    <dialog id="editCampaignModal" class="campaign-modal">

        <div class="campaign-modal-header">

            <div>
                <h2>Edit Campaign</h2>
                <p>Update your campaign information.</p>
            </div>

            <button type="button"
                    class="campaign-close-btn"
                    onclick="document.getElementById('editCampaignModal').close()">
                &times;
            </button>

        </div>

        <form method="POST"
              action="{{ route('admin.campaigns.update', $campaign->id) }}">

            @csrf
            @method('PUT')

            <div class="campaign-form">

                <div class="campaign-field">

                    <label>Campaign Title *</label>

                    <input type="text"
                           name="title"
                           value="{{ old('title', $campaign->title) }}"
                           required>

                </div>

                <div class="campaign-field">

                    <label>Campaign Goal *</label>

                    <input type="text"
                           name="campaign_goal"
                           value="{{ old('campaign_goal', $campaign->campaign_goal) }}"
                           required>

                </div>

                <div class="campaign-field">

                    <label>Target Audience</label>

                    <input type="text"
                           name="target_audience"
                           value="{{ old('target_audience', $campaign->target_audience) }}">

                </div>

                <div class="campaign-field">

                    <label>Description</label>

                    <textarea name="description"
                              rows="4">{{ old('description', $campaign->description) }}</textarea>

                </div>

                <div class="campaign-form-grid">

                    <div class="campaign-field">

                        <label>Content Language *</label>

                        <select name="content_language" required>

                            <option value="en"
                                @selected(old('content_language', $campaign->content_language) === 'en')>
                                English
                            </option>

                            <option value="ar"
                                @selected(old('content_language', $campaign->content_language) === 'ar')>
                                Arabic
                            </option>

                            <option value="both"
                                @selected(old('content_language', $campaign->content_language) === 'both')>
                                Arabic & English
                            </option>

                        </select>

                    </div>

                    <div class="campaign-field">

                        <label>Content Style</label>

                        <select name="content_style">

                            @foreach(['Fun and creative', 'Educational', 'Professional', 'Friendly', 'Inspirational'] as $style)

                                <option value="{{ $style }}"
                                    @selected(old('content_style', $campaign->content_style) === $style)>
                                    {{ $style }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="campaign-field">

                        <label>Start Date</label>

                        <input type="date"
                               name="start_date"
                               value="{{ old('start_date', $campaign->start_date ? \Carbon\Carbon::parse($campaign->start_date)->format('Y-m-d') : '') }}">

                    </div>

                    <div class="campaign-field">

                        <label>End Date</label>

                        <input type="date"
                               name="end_date"
                               value="{{ old('end_date', $campaign->end_date ? \Carbon\Carbon::parse($campaign->end_date)->format('Y-m-d') : '') }}">

                    </div>

                </div>

            </div>

            <div class="campaign-modal-footer">

                <button type="button"
                        class="campaign-cancel-btn"
                        onclick="document.getElementById('editCampaignModal').close()">
                    Cancel
                </button>

                <button type="submit" class="campaign-add-btn">
                    Save Changes
                </button>

            </div>

        </form>

    </dialog>

    {{-- AI Loading Overlay --}}

    <div id="aiLoadingOverlay"
         class="studio-loading-overlay"
         hidden>

        <div class="studio-loading-card">

            <div class="studio-spinner"></div>

            <h2>AI is working its magic...</h2>

            <p>Please wait while your content is being generated.</p>

        </div>

    </div>

</div>

<div class="campaign-publish-panel">

    <h3>Website Publication</h3>

    @if($campaign->status === 'active')

        <p class="publish-success">
            Campaign is published.
        </p>

        <form method="POST"
              action="{{ route('admin.campaigns.unpublish', $campaign->id) }}">

            @csrf
            @method('PATCH')

            <button type="submit" class="campaign-unpublish-btn">
                Unpublish
            </button>

        </form>

    @elseif($campaign->poster_image && !empty($campaign->ai_content['caption']))

        <p>Approved content is ready to publish.</p>

        <form method="POST"
              action="{{ route('admin.campaigns.publish', $campaign->id) }}">

            @csrf
            @method('PATCH')

            <button type="submit" class="campaign-publish-btn">
                Publish to Website
            </button>

        </form>

    @else

        <p>
            Approve the poster and caption before publishing.
        </p>

        <button class="campaign-publish-btn" disabled>
            Publish to Website
        </button>

    @endif

</div>


<div class="campaign-publish-panel">

    <h3>Social Media Sharing</h3>

    @if($campaign->status === 'active')

        @php
            $facebookLink = route('campaign.public', [
                'code' => $campaign->tracking_code,
                'source' => 'facebook'
            ]);

            $instagramLink = route('campaign.public', [
                'code' => $campaign->tracking_code,
                'source' => 'instagram'
            ]);
        @endphp

        <div class="social-sharing-grid">

            <div class="social-sharing-card">

                <h4>Facebook</h4>

                <input type="text"
                       id="facebookCampaignLink"
                       value="{{ $facebookLink }}"
                       readonly>

                <button type="button"
                        class="facebook-copy-btn"
                        onclick="navigator.clipboard.writeText(
                            document.getElementById('facebookCampaignLink').value
                        ).then(() => this.textContent = 'Copied!')">

                    Copy Facebook Link

                </button>

            </div>

            <div class="social-sharing-card">

                <h4>Instagram</h4>

                <input type="text"
                       id="instagramCampaignLink"
                       value="{{ $instagramLink }}"
                       readonly>

                <button type="button"
                        class="instagram-copy-btn"
                        onclick="navigator.clipboard.writeText(
                            document.getElementById('instagramCampaignLink').value
                        ).then(() => this.textContent = 'Copied!')">

                    Copy Instagram Link

                </button>

            </div>

        </div>

    @else

        <p>Publish the campaign to enable sharing links.</p>

    @endif

</div>
@endsection

@push('scripts')

<script>

    document.querySelectorAll('.generation-form').forEach(form => {

        form.addEventListener('submit', function(event) {

            if (this.dataset.submitting === 'true') {
                event.preventDefault();
                return;
            }

            this.dataset.submitting = 'true';

            document.getElementById('aiLoadingOverlay').hidden = false;

            document.querySelectorAll('.studio-generate-btn').forEach(button => {
                button.disabled = true;
            });

        });

    });

    async function copyContent(button) {

        const card = button.closest(
            '.studio-result-card, .studio-history-card'
        );

        const content = card.querySelector('.studio-text-content');

        if (!content) return;

        try {

            await navigator.clipboard.writeText(content.textContent.trim());

            const originalText = button.textContent;

            button.textContent = 'Copied!';

            setTimeout(() => {
                button.textContent = originalText;
            }, 2000);

        } catch (error) {

            alert('Unable to copy content.');

        }

    }

    @if($errors->any() && old('title') !== null)

        document.getElementById('editCampaignModal').showModal();

    @endif

</script>

@endpush
