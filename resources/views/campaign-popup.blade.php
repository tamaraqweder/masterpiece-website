@php
    $popupCampaign = collect($campaigns ?? [])->first();
@endphp

@if($popupCampaign)

<div id="cmj-promo-popup"
     data-campaign-id="{{ $popupCampaign->id }}"
     role="region"
     aria-labelledby="cmj-promo-title"
     hidden>

    <div class="promo-card">

        <button type="button"
                class="promo-close"
                aria-label="Close advertisement">
            &times;
        </button>

        <button type="button"
                class="promo-toggle"
                aria-expanded="false"
                aria-controls="cmj-promo-details">

            <span class="promo-image">
                <img src="{{ asset('storage/' . $popupCampaign->poster_image) }}"
                     alt="{{ $popupCampaign->title }}">
            </span>

            <span class="promo-summary">

                <span class="promo-label">What's New</span>

                <span class="promo-title"
                      id="cmj-promo-title"
                      dir="auto">
                    {{ $popupCampaign->title }}
                </span>

                <span class="promo-more">
                    Discover More &#8593;
                </span>

            </span>

        </button>

        <div class="promo-content"
             id="cmj-promo-details"
             hidden>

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