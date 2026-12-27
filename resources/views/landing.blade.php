<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CMJ Q — Children's Museum Jordan</title>
  <meta name="description" content="CMJ Q — a proposed graduation project for Children's Museum Jordan: smart reservations, digital queue and QR check-in. Frontend prototype with demonstration data.">
  <!-- Laravel: <meta name="csrf-token" content="{{ csrf_token() }}"> -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Aref+Ruqaa:wght@400;700&family=Great+Vibes&family=IBM+Plex+Sans+Arabic:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('landing/css/app.css') }}">
  {{-- Masterpiece redesign: landing.css + public-pages.css replaced by masterpiece.css (old files kept on disk) --}}
<link rel="stylesheet" href="{{ asset('landing/css/campaign-popup.css') }}">
<link rel="stylesheet" href="{{ asset('css/shared/popup.css') }}">
<script src="{{ asset('js/shared/popup.js') }}"></script>
<link rel="stylesheet" href="{{ asset('landing/css/masterpiece.css') }}">
<link rel="stylesheet" href="{{ asset('css/shared/chatbot.css') }}">
</head>
<body>
  <a class="skip" href="#main" onclick="event.preventDefault();var m=document.getElementById('main');m&&m.focus();">Skip to content</a>
  <div id="boot" aria-hidden="true"><span class="brand-mark"><i></i><i></i><i></i></span></div>
  <div id="app" data-login="{{ route('login') }}"></div>
  <noscript>CMJ Q needs JavaScript to run this interactive prototype.</noscript>

  <script src="{{ asset('landing/js/vendor/qr-encoder.js') }}"></script>
  <script src="{{ asset('landing/js/config.js') }}"></script>

  <script>
      SQ.ticketTypes = {{ \Illuminate\Support\Js::from($ticketTypes) }};
      SQ.reviews = {{ \Illuminate\Support\Js::from($reviews ?? []) }};
  </script>
  <script src="{{ asset('landing/js/i18n.js') }}"></script>
  <script src="{{ asset('landing/js/landing-data.js') }}"></script>
  <script src="{{ asset('landing/js/components.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <script src="{{ asset('landing/js/landing.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@studio-freight/lenis@1.0.42/dist/lenis.min.js"></script>
  <script src="{{ asset('landing/js/museum3d.js') }}"></script>
  <script src="{{ asset('landing/js/public-pages.js') }}"></script>
  <script src="{{ asset('landing/js/motion.js') }}"></script>
  <script src="{{ asset('landing/js/landing-init.js') }}"></script>
@include('campaign-popup')

<script src="{{ asset('landing/js/campaign-popup.js') }}"></script>
@include('components.chatbot')

<script src="{{ asset('js/shared/chatbot.js') }}"></script>
</body>
</html>
