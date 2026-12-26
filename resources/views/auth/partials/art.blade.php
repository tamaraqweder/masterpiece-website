{{-- Masterpiece auth: photo side (shared by admin login, visitor/staff login and register) --}}
@php
    $variant = $variant ?? 'public';
@endphp

<aside class="au-art au-art--{{ $variant }}" aria-hidden="true">

    <img class="au-photo" src="{{ asset('landing/images/museum.png') }}" alt="">


    <div class="au-art-copy">

        <p class="au-script"
           data-en="Children’s Museum"
           data-ar="متحف الأطفال">Children’s Museum</p>

        @if ($variant === 'admin')
            <h1 data-en="The control room behind every visit."
                data-ar="غرفة التحكم خلف كل زيارة.">The control room behind every visit.</h1>
        @elseif ($variant === 'register')
            <h1 data-en="One account. Every adventure."
                data-ar="حساب واحد. كل المغامرات.">One account. Every adventure.</h1>
        @else
            <h1 data-en="Discover. Learn. Explore."
                data-ar="اكتشف. تعلّم. استكشف.">Discover. Learn. Explore.</h1>
        @endif

        <ul class="au-chips">
            @if ($variant === 'admin')
                <li><i class="c-sun"></i><span data-en="Bookings and time slots" data-ar="الحجوزات والمواعيد">Bookings and time slots</span></li>
                <li><i class="c-sky"></i><span data-en="Staff approvals" data-ar="موافقات الموظفين">Staff approvals</span></li>
                <li><i class="c-coral"></i><span data-en="AI campaign studio" data-ar="استوديو الحملات الذكي">AI campaign studio</span></li>
            @else
                <li><i class="c-sun"></i><span data-en="Book a time slot" data-ar="احجز موعدك">Book a time slot</span></li>
                <li><i class="c-sky"></i><span data-en="One QR for the family" data-ar="رمز واحد للعائلة">One QR for the family</span></li>
                <li><i class="c-mint"></i><span data-en="Adventure passport" data-ar="جواز المغامرات">Adventure passport</span></li>
            @endif
        </ul>

    </div>

</aside>
