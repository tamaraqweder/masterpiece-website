@extends('layouts.visitor')

@section('title', 'Book a Visit')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-booking.css') }}">
@endpush

@section('content')

@php
    $ticketNames = [
        'Resident Families' => 'العائلات المقيمة',
        'Non-Resident' => 'غير المقيمين',
        'Children Under 1 Year' => 'الأطفال دون عمر السنة',
        'Organized Groups' => 'المجموعات المنظمة',
    ];

    $arabicTime = function ($date) {
        return $date->format('h:i')
            . ($date->format('A') === 'AM'
                ? ' صباحاً'
                : ' مساءً');
    };

    $tones = ['sky', 'sun', 'mint', 'coral'];
@endphp

<div class="vk-page vb-page">

    {{-- Page Heading --}}
    <header class="vb-hero">
        <div class="vk-body vb-hero-in">
            <div class="vb-hero-copy">
                <p class="vk-script" data-en="Book a visit" data-ar="احجز زيارة">Book a visit</p>
                <h1 data-en="Let's plan your visit."
                    data-ar="لنخطط لزيارتك.">
                    Let's plan your visit.
                </h1>
                <p class="vb-lead"
                   data-en="Pick a time, choose your tickets and get ready to explore."
                   data-ar="اختر موعدك وتذاكرك واستعد للاستكشاف.">
                    Pick a time, choose your tickets and get ready to explore.
                </p>
            </div>

            {{-- Booking Steps --}}
            <ol class="vb-steps">
                <li class="is-now"><b>1</b><span data-en="Book a Visit" data-ar="احجز زيارة">Book a Visit</span></li>
                <li><b>2</b><span data-en="Booking Summary" data-ar="ملخص الحجز">Booking Summary</span></li>
                <li><b>3</b><span data-en="Payment" data-ar="الدفع">Payment</span></li>
                <li><b>4</b><span data-en="Your Ticket" data-ar="تذكرتك">Your Ticket</span></li>
            </ol>
        </div>
    </header>

    {{-- Error Messages --}}
    @if(session('error'))
        <div data-cmj-popup="error" hidden>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div data-cmj-popup="error" hidden>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Booking Form --}}
    <form action="{{ route('visitor.booking.summary') }}"
          method="POST"
          id="booking-form"
          class="vk-body vb-layout">
        @csrf

        <div class="vb-main">

            {{-- Select Time Slot --}}
            <section class="vb-card vb-card--sky">
                <div class="vb-card-head">
                    <span class="vb-num">1</span>
                    <div>
                        <h2 data-en="When are we going?" data-ar="متى ترغب بالزيارة؟">When are we going?</h2>
                        <p data-en="Choose an available visit." data-ar="اختر أحد المواعيد المتاحة.">Choose an available visit.</p>
                    </div>
                </div>

                <div class="vb-slots">
                    @forelse($timeSlots as $slot)
                        @php
                            $start = \Carbon\Carbon::parse($slot->start_at);
                            $end = \Carbon\Carbon::parse($slot->end_at);
                            $dateEn = $start->format('D, d M Y');
                            $dateAr = $start->copy()->locale('ar')->translatedFormat('l، d F Y');
                            $timeEn = $start->format('h:i A') . ' - ' . $end->format('h:i A');
                            $timeAr = $arabicTime($start) . ' - ' . $arabicTime($end);
                        @endphp

                        <label class="vb-slot">
                            <input type="radio"
                                   name="time_slot_id"
                                   value="{{ $slot->id }}"
                                   data-capacity="{{ $slot->remaining_capacity }}"
                                   data-date="{{ $dateEn }}"
                                   data-date-ar="{{ $dateAr }}"
                                   data-time="{{ $timeEn }}"
                                   data-time-ar="{{ $timeAr }}"
                                   @checked(old('time_slot_id', request('time_slot_id')) == $slot->id)
                                   required>

                            <span class="vb-slot-cal">
                                <small data-en="{{ $start->format('M') }}"
                                       data-ar="{{ $start->copy()->locale('ar')->translatedFormat('M') }}">
                                    {{ $start->format('M') }}
                                </small>
                                <b>{{ $start->format('d') }}</b>
                            </span>

                            <span class="vb-slot-info">
                                <span class="vb-slot-day"
                                      data-en="{{ $start->format('l') }}"
                                      data-ar="{{ $start->copy()->locale('ar')->translatedFormat('l') }}">
                                    {{ $start->format('l') }}
                                </span>
                                <strong dir="auto"
                                        data-en="{{ $timeEn }}"
                                        data-ar="{{ $timeAr }}">
                                    {{ $timeEn }}
                                </strong>
                                <span class="vb-slot-cap">
                                    {{ $slot->remaining_capacity }}
                                    <span data-en="places left" data-ar="أماكن متبقية">places left</span>
                                </span>
                            </span>

                            <span class="vb-check" aria-hidden="true">✓</span>
                        </label>
                    @empty
                        <p class="vh-empty"
                           data-en="No available time slots."
                           data-ar="لا توجد مواعيد متاحة حالياً.">
                            No available time slots.
                        </p>
                    @endforelse
                </div>
            </section>

            {{-- Select Tickets --}}
            <section class="vb-card vb-card--sun">
                <div class="vb-card-head">
                    <span class="vb-num">2</span>
                    <div>
                        <h2 data-en="Who's coming?" data-ar="من سيشارك في الزيارة؟">Who's coming?</h2>
                        <p data-en="Choose your tickets and quantities." data-ar="اختر أنواع التذاكر وعددها.">Choose your tickets and quantities.</p>
                    </div>
                </div>

                <div class="vb-tickets">
                    @forelse($ticketTypes as $ticket)
                        @php $ticketNameAr = $ticketNames[$ticket->name] ?? $ticket->name; @endphp

                        <article class="vb-ticket vk-tone-{{ $tones[$loop->index % 4] }}">

                            <span class="vb-ticket-stub" aria-hidden="true">
                                <b>Q</b>
                                <small data-en="ADMIT" data-ar="دخول">ADMIT</small>
                            </span>

                            <div class="vb-ticket-info">
                                <h3 data-en="{{ $ticket->name }}" data-ar="{{ $ticketNameAr }}">{{ $ticket->name }}</h3>
                                <p dir="auto">{{ $ticket->description }}</p>
                                <strong class="vb-price">
                                    {{ number_format($ticket->price, 3) }}
                                    <small data-en="JOD" data-ar="د.أ">JOD</small>
                                </strong>
                            </div>

                            <div class="vb-qty">
                                <label for="ticket-{{ $ticket->id }}"
                                       class="vk-sr"
                                       data-en="Quantity"
                                       data-ar="العدد">
                                    Quantity
                                </label>
                                <div class="quantity-control">
                                    <button type="button"
                                            class="qty-btn minus"
                                            aria-label="Decrease quantity"
                                            data-label-en="Decrease quantity"
                                            data-label-ar="تقليل العدد">
                                        &#8722;
                                    </button>
                                    <input type="number"
                                           id="ticket-{{ $ticket->id }}"
                                           class="ticket-input"
                                           name="tickets[{{ $ticket->id }}]"
                                           value="{{ old('tickets.' . $ticket->id, 0) }}"
                                           data-price="{{ $ticket->price }}"
                                           data-name="{{ $ticket->name }}"
                                           data-name-ar="{{ $ticketNameAr }}"
                                           min="0"
                                           step="1"
                                           required>
                                    <button type="button"
                                            class="qty-btn plus"
                                            aria-label="Increase quantity"
                                            data-label-en="Increase quantity"
                                            data-label-ar="زيادة العدد">
                                        +
                                    </button>
                                </div>
                            </div>

                        </article>
                    @empty
                        <p class="vh-empty"
                           data-en="No available ticket types."
                           data-ar="لا توجد أنواع تذاكر متاحة حالياً.">
                            No available ticket types.
                        </p>
                    @endforelse
                </div>
            </section>

        </div>

        {{-- Booking Summary Sidebar --}}
        <aside class="vb-side">
            <div class="vb-pass">

                <div class="vb-pass-head">
                    <span class="vb-pass-brand">CMJ Q</span>
                    <h2 data-en="Your visit pass" data-ar="بطاقة زيارتك">Your visit pass</h2>
                    <small data-en="Children's Museum Jordan" data-ar="متحف الأطفال الأردن">Children's Museum Jordan</small>
                </div>

                <div class="vb-pass-body">
                    <div class="vb-field">
                        <small data-en="VISIT DATE" data-ar="تاريخ الزيارة">VISIT DATE</small>
                        <b id="selected-date" dir="auto">&mdash;</b>
                    </div>
                    <div class="vb-field">
                        <small data-en="TIME" data-ar="وقت الزيارة">TIME</small>
                        <b id="selected-time" dir="auto">&mdash;</b>
                    </div>
                    <div class="vb-field">
                        <small data-en="TOTAL VISITORS" data-ar="إجمالي الزوار">TOTAL VISITORS</small>
                        <b id="total-visitors">0</b>
                    </div>

                    {{-- Selected Tickets (filled by booking.js) --}}
                    <div class="vb-lines" id="selected-tickets"></div>

                    {{-- Capacity Warning --}}
                    <div class="vb-warn" id="capacity-warning" hidden>
                        <span data-en="The number of visitors exceeds the available capacity."
                              data-ar="عدد الزوار يتجاوز السعة المتاحة.">
                            The number of visitors exceeds the available capacity.
                        </span>
                    </div>
                </div>

                {{-- Estimated Total --}}
                <div class="vb-total">
                    <span data-en="Estimated total" data-ar="الإجمالي المتوقع">Estimated total</span>
                    <div>
                        <b id="booking-total">0.000</b>
                        <small data-en="JOD" data-ar="د.أ">JOD</small>
                    </div>
                </div>

                {{-- Continue Button --}}
                <button type="submit"
                        id="continue-booking"
                        class="vb-continue"
                        @disabled($timeSlots->isEmpty() || $ticketTypes->isEmpty())>
                    <span data-en="Continue to Summary" data-ar="المتابعة إلى ملخص الحجز">Continue to Summary</span>
                    <span class="flip-rtl" aria-hidden="true">&rarr;</span>
                </button>

            </div>

            <p class="vb-tip">
                <span aria-hidden="true">✦</span>
                <span data-en="One booking, one adventure together."
                      data-ar="حجز واحد ومغامرة مشتركة.">
                    One booking, one adventure together.
                </span>
            </p>
        </aside>

    </form>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('js/visitor/booking.js') }}"></script>
@endpush
