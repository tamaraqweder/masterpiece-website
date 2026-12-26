@php
    $popupCampaign = collect($campaigns ?? [])->first();
@endphp

@if($popupCampaign)

{{-- Masterpiece: campaign "what's on" strip + poster sheet (same data as before) --}}
<div id="cmj-promo-popup"
     data-campaign-id="{{ $popupCampaign->id }}"
     role="region"
     aria-labelledby="cmj-promo-title"
     hidden>

    <div class="promo-strip">

        <button type="button" class="promo-toggle" aria-expanded="false" aria-controls="cmj-promo-details">
            <span class="promo-thumb">
                <img src="{{ asset('storage/' . $popupCampaign->poster_image) }}" alt="">
            </span>
            <span class="promo-summary">
                <span class="promo-label" data-en="What's on at the museum" data-ar="جديد في المتحف">What's on at the museum</span>
                <span class="promo-title" id="cmj-promo-title" dir="auto">{{ $popupCampaign->title }}</span>
            </span>
            <span class="promo-open" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M7 17 17 7M9 7h8v8"/></svg>
            </span>
        </button>

        <button type="button" class="promo-close" aria-label="Close advertisement">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>

    </div>

    <div class="promo-sheet" id="cmj-promo-details" hidden>
        <div class="promo-sheet-in" role="dialog" aria-modal="true" aria-labelledby="cmj-promo-sheet-title">

            <button type="button" class="promo-sheet-x" aria-label="Close">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>

            <figure class="promo-poster">
                <img src="{{ asset('storage/' . $popupCampaign->poster_image) }}" alt="{{ $popupCampaign->title }}">
            </figure>

            <div class="promo-copy">
                <span class="promo-label" data-en="New at the museum" data-ar="جديد في المتحف">New at the museum</span>
                <h2 id="cmj-promo-sheet-title" dir="auto">{{ $popupCampaign->title }}</h2>
                @if(!empty($popupCampaign->ai_content['caption'] ?? ''))
                    <p class="promo-caption" dir="auto">{{ $popupCampaign->ai_content['caption'] }}</p>
                @endif
                <a href="{{ route('login') }}" class="promo-book">
                    <span data-en="Book your visit" data-ar="احجز زيارتك">Book your visit</span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>

        </div>
    </div>

</div>

@endif
