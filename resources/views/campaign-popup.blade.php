@php
    $popupCampaign = collect($campaigns ?? [])->first();
@endphp

@if($popupCampaign)

<div id="cmj-promo-popup"
     data-campaign-id="{{ $popupCampaign->id }}"
     role="dialog"
     aria-modal="true"
     aria-labelledby="cmj-promo-title"
     hidden>

    <div class="promo-card">

        <button type="button"
                class="promo-close"
                aria-label="Close">
            &times;
        </button>

        <div class="promo-image">

            <img src="{{ asset('storage/' . $popupCampaign->poster_image) }}"
                 alt="{{ $popupCampaign->title }}">

        </div>

        <div class="promo-content">

            <span class="promo-label">
                Latest Campaign
            </span>

            <h2 class="promo-title"
                id="cmj-promo-title"
                dir="auto">
                {{ $popupCampaign->title }}
            </h2>

            <p class="promo-caption" dir="auto">
                {{ $popupCampaign->ai_content['caption'] ?? '' }}
            </p>

            <a href="#book" class="promo-book">
                Book Your Visit
            </a>

        </div>

    </div>

</div>

@endif