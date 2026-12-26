{{--
    Masterpiece visitor page header.
    $tone:   sky | sun | mint | coral
    $art:    ticket | passport | star | chat | bell | user
    $photo:  optional image path under public/landing/images
    $script: [en, ar]   small hand-written line
    $title:  [en, ar]
    $lead:   [en, ar]
    $stats:  optional [[label_en, label_ar, value], ...]
    $chips:  optional raw HTML shown under the lead (already escaped by the caller)
--}}
@php
    $tone = $tone ?? 'sky';
    $art = $art ?? 'ticket';
    $stats = $stats ?? [];
@endphp

<header class="vk-hero vk-tone-{{ $tone }}">

    <div class="vk-hero-in">

        <div class="vk-hero-copy">
            <p class="vk-script" data-en="{{ $script[0] }}" data-ar="{{ $script[1] }}">{{ $script[0] }}</p>
            <h1 data-en="{{ $title[0] }}" data-ar="{{ $title[1] }}">{{ $title[0] }}</h1>
            <p class="vk-lead" data-en="{{ $lead[0] }}" data-ar="{{ $lead[1] }}">{{ $lead[0] }}</p>
            @isset($chips)
                <div class="vk-hero-chips">{!! $chips !!}</div>
            @endisset
            @isset($actions)
                <div class="vk-hero-actions">{!! $actions !!}</div>
            @endisset
        </div>

        <div class="vk-visual">
        @isset($photo)
            <figure class="vk-polaroid" aria-hidden="true">
                <img src="{{ asset('landing/images/' . $photo) }}" alt="" loading="eager">
            </figure>
        @endisset
        <div class="vk-art vk-art--{{ $art }}" aria-hidden="true">
            @switch($art)
                @case('ticket')
                    <svg viewBox="0 0 260 200"><g transform="rotate(-8 130 100)"><rect x="30" y="50" width="200" height="104" rx="18" fill="#fffdf8"/><rect x="30" y="50" width="62" height="104" rx="18" fill="#ffda76"/><rect x="74" y="50" width="18" height="104" fill="#ffda76"/><circle cx="92" cy="50" r="10" fill="currentColor"/><circle cx="92" cy="154" r="10" fill="currentColor"/><path d="M92 66v72" stroke="#243247" stroke-width="2" stroke-dasharray="5 6"/><rect x="110" y="72" width="80" height="10" rx="5" fill="#243247"/><rect x="110" y="92" width="56" height="8" rx="4" fill="#b9ddf5"/><rect x="110" y="110" width="68" height="8" rx="4" fill="#bce5d0"/><g fill="#243247"><rect x="196" y="98" width="6" height="6"/><rect x="204" y="98" width="6" height="6"/><rect x="196" y="106" width="6" height="6"/><rect x="212" y="106" width="6" height="6"/><rect x="204" y="114" width="6" height="6"/><rect x="212" y="122" width="6" height="6"/><rect x="196" y="122" width="6" height="6"/></g><text x="61" y="110" text-anchor="middle" font-size="26" font-weight="700" fill="#243247">Q</text></g></svg>
                    @break
                @case('passport')
                    <svg viewBox="0 0 260 200"><g transform="rotate(6 130 100)"><rect x="70" y="24" width="124" height="158" rx="14" fill="#243247"/><rect x="78" y="32" width="108" height="142" rx="10" fill="none" stroke="#ffda76" stroke-width="1.5" opacity=".6"/><circle cx="132" cy="92" r="30" fill="none" stroke="#ffda76" stroke-width="3"/><path d="M132 70l6 14 15 2-11 10 3 15-13-8-13 8 3-15-11-10 15-2z" fill="#ffda76"/><rect x="104" y="138" width="56" height="7" rx="3.5" fill="#ffda76" opacity=".8"/><rect x="114" y="152" width="36" height="5" rx="2.5" fill="#ffda76" opacity=".5"/></g><g transform="rotate(-14 210 150)"><circle cx="210" cy="150" r="30" fill="none" stroke="#b9503c" stroke-width="3" stroke-dasharray="4 3"/><circle cx="210" cy="150" r="22" fill="#ffb5a7" opacity=".55"/><text x="210" y="156" text-anchor="middle" font-size="16" font-weight="700" fill="#b9503c">CMJ</text></g></svg>
                    @break
                @case('star')
                    <svg viewBox="0 0 260 200"><path d="M112 20h16l-8 70zM132 20h16l-12 70z" fill="#b9503c"/><path d="M104 20h20l-6 56zM136 20h20l-14 56z" fill="#ff9a85"/><circle cx="130" cy="122" r="58" fill="#ffda76"/><circle cx="130" cy="122" r="46" fill="none" stroke="#8a6200" stroke-width="2" stroke-dasharray="3 4"/><path d="M130 88l10 22 24 3-18 16 5 24-21-12-21 12 5-24-18-16 24-3z" fill="#fffdf8"/><circle cx="214" cy="56" r="12" fill="#bce5d0"/><circle cx="46" cy="150" r="9" fill="#b9ddf5"/></svg>
                    @break
                @case('chat')
                    <svg viewBox="0 0 260 200"><rect x="36" y="34" width="150" height="92" rx="26" fill="#fffdf8"/><path d="M70 126l-6 30 32-30z" fill="#fffdf8"/><g fill="#f2b632"><path d="M70 72l5 10 11 1-8 8 2 11-10-6-10 6 2-11-8-8 11-1z"/><path d="M110 72l5 10 11 1-8 8 2 11-10-6-10 6 2-11-8-8 11-1z"/><path d="M150 72l5 10 11 1-8 8 2 11-10-6-10 6 2-11-8-8 11-1z"/></g><rect x="120" y="110" width="110" height="64" rx="22" fill="#243247"/><rect x="140" y="132" width="58" height="7" rx="3.5" fill="#ffda76"/><rect x="140" y="148" width="40" height="7" rx="3.5" fill="#b9ddf5"/></svg>
                    @break
                @case('bell')
                    <svg viewBox="0 0 260 200"><path d="M130 30c-30 0-48 22-48 52v30l-14 22h124l-14-22V82c0-30-18-52-48-52z" fill="#fffdf8"/><circle cx="130" cy="146" r="14" fill="#243247"/><circle cx="168" cy="44" r="18" fill="#b9503c"/><text x="168" y="50" text-anchor="middle" font-size="17" font-weight="700" fill="#fff">3</text><path d="M58 70q-14 20 0 40M202 70q14 20 0 40" stroke="#243247" stroke-width="4" fill="none" stroke-linecap="round" opacity=".35"/></svg>
                    @break
                @default
                    <svg viewBox="0 0 260 200"><g transform="rotate(-6 130 100)"><rect x="36" y="40" width="190" height="120" rx="20" fill="#fffdf8"/><rect x="36" y="40" width="190" height="34" rx="20" fill="#243247"/><rect x="36" y="58" width="190" height="16" fill="#243247"/><circle cx="84" cy="114" r="26" fill="#bce5d0"/><circle cx="84" cy="106" r="10" fill="#243247"/><path d="M64 132a20 16 0 0 1 40 0z" fill="#243247"/><rect x="124" y="96" width="78" height="9" rx="4.5" fill="#243247"/><rect x="124" y="114" width="58" height="7" rx="3.5" fill="#b9ddf5"/><rect x="124" y="128" width="66" height="7" rx="3.5" fill="#ffda76"/></g></svg>
            @endswitch
        </div>
        </div>

    </div>

    @if (count($stats))
        <div class="vk-stats">
            @foreach ($stats as [$en, $ar, $value])
                <div class="vk-stat">
                    <b>{{ $value }}</b>
                    <span data-en="{{ $en }}" data-ar="{{ $ar }}">{{ $en }}</span>
                </div>
            @endforeach
        </div>
    @endif

</header>
