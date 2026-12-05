
@extends('layouts.visitor')

@section('title', 'Book a Visit')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/booking.css') }}">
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

@endphp

<div class="booking-container booking-page">

    {{-- Page Heading --}}

    <div class="booking-heading">

        <span class="eyebrow"
              data-en="BOOK A VISIT"
              data-ar="احجز زيارة">
            BOOK A VISIT
        </span>

        <h1 data-en="Let's plan your visit."
            data-ar="لنخطط لزيارتك.">
            Let's plan your visit.
        </h1>

        <p data-en="Pick a time, choose your tickets and get ready to explore."
           data-ar="اختر موعدك وتذاكرك واستعد للاستكشاف.">
            Pick a time, choose your tickets and get ready to explore.
        </p>

    </div>


    {{-- Booking Steps --}}

    <div class="booking-steps">

        <div class="step current">

            <b>01</b>

            <span data-en="Book a Visit"
                  data-ar="احجز زيارة">
                Book a Visit
            </span>

        </div>

        <div class="step">

            <b>02</b>

            <span data-en="Booking Summary"
                  data-ar="ملخص الحجز">
                Booking Summary
            </span>

        </div>

        <div class="step">

            <b>03</b>

            <span data-en="Payment"
                  data-ar="الدفع">
                Payment
            </span>

        </div>

        <div class="step">

            <b>04</b>

            <span data-en="Your Ticket"
                  data-ar="تذكرتك">
                Your Ticket
            </span>

        </div>

    </div>


    {{-- Error Messages --}}

    @if(session('error'))

        <div class="error-message">
            {{ session('error') }}
        </div>

    @endif

    @if($errors->any())

        <div class="error-message">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif


    {{-- Booking Form --}}

    <form action="{{ route('visitor.booking.summary') }}"
          method="POST"
          id="booking-form">

        @csrf

        <div class="booking-layout">

            <div class="booking-main">

                {{-- Select Time Slot --}}

                <section class="booking-section">

                    <div class="booking-section-heading">

                        <span class="section-number">01</span>

                        <div>

                            <h2 data-en="When are we going?"
                                data-ar="متى ترغب بالزيارة؟">

                                When are we going?

                            </h2>

                            <p data-en="Choose an available visit."
                               data-ar="اختر أحد المواعيد المتاحة.">

                                Choose an available visit.

                            </p>

                        </div>

                    </div>

                    <div class="slots-grid">

                        @forelse($timeSlots as $slot)

                            @php

                                $start = \Carbon\Carbon::parse(
                                    $slot->start_at
                                );

                                $end = \Carbon\Carbon::parse(
                                    $slot->end_at
                                );

                                $dateEn = $start->format('D, d M Y');

                                $dateAr = $start->copy()
                                    ->locale('ar')
                                    ->translatedFormat('l، d F Y');

                                $timeEn = $start->format('h:i A')
                                    . ' - '
                                    . $end->format('h:i A');

                                $timeAr = $arabicTime($start)
                                    . ' - '
                                    . $arabicTime($end);

                            @endphp

                            <label class="slot-card">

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

                                <div class="slot-calendar">

                                    <span class="slot-month"
                                          data-en="{{ $start->format('M Y') }}"
                                          data-ar="{{ $start->copy()->locale('ar')->translatedFormat('M Y') }}">

                                        {{ $start->format('M Y') }}

                                    </span>

                                    <b class="slot-day">

                                        {{ $start->format('d') }}

                                    </b>

                                    <span class="slot-weekday"
                                          data-en="{{ $start->format('l') }}"
                                          data-ar="{{ $start->copy()->locale('ar')->translatedFormat('l') }}">

                                        {{ $start->format('l') }}

                                    </span>

                                </div>

                                <div class="slot-information">

                                    <strong dir="auto"
                                            data-en="{{ $timeEn }}"
                                            data-ar="{{ $timeAr }}">

                                        {{ $timeEn }}

                                    </strong>

                                    <div class="slot-capacity">

                                        <i></i>

                                        {{ $slot->remaining_capacity }}

                                        <span data-en="places left"
                                              data-ar="أماكن متبقية">

                                            places left

                                        </span>

                                    </div>

                                </div>

                                <span class="slot-check">
                                    &#10003;
                                </span>

                            </label>

                        @empty

                            <div class="empty-state">

                                <p data-en="No available time slots."
                                   data-ar="لا توجد مواعيد متاحة حالياً.">

                                    No available time slots.

                                </p>

                            </div>

                        @endforelse

                    </div>

                </section>


                {{-- Select Tickets --}}

                <section class="booking-section">

                    <div class="booking-section-heading">

                        <span class="section-number yellow">
                            02
                        </span>

                        <div>

                            <h2 data-en="Who's coming?"
                                data-ar="من سيشارك في الزيارة؟">

                                Who's coming?

                            </h2>

                            <p data-en="Choose your tickets and quantities."
                               data-ar="اختر أنواع التذاكر وعددها.">

                                Choose your tickets and quantities.

                            </p>

                        </div>

                    </div>

                    <div class="tickets-grid">

                        @forelse($ticketTypes as $ticket)

                            @php

                                $ticketNameAr = $ticketNames[$ticket->name]
                                    ?? $ticket->name;

                            @endphp

                            <article class="ticket-card">

                                <div class="ticket-decoration">

                                    <span>CMJ</span>

                                    <b>Q</b>

                                    <small data-en="ADMIT"
                                           data-ar="دخول">
                                        ADMIT
                                    </small>

                                </div>

                                <div class="ticket-information">

                                    <h3 data-en="{{ $ticket->name }}"
                                        data-ar="{{ $ticketNameAr }}">

                                        {{ $ticket->name }}

                                    </h3>

                                    <p dir="auto">

                                        {{ $ticket->description }}

                                    </p>

                                    <strong class="ticket-price">

                                        {{ number_format($ticket->price, 3) }}

                                        <small data-en="JOD"
                                               data-ar="د.أ">

                                            JOD

                                        </small>

                                    </strong>

                                </div>

                                <div class="ticket-quantity">

                                    <label for="ticket-{{ $ticket->id }}"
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

                            <div class="empty-state">

                                <p data-en="No available ticket types."
                                   data-ar="لا توجد أنواع تذاكر متاحة حالياً.">

                                    No available ticket types.

                                </p>

                            </div>

                        @endforelse

                    </div>

                </section>

            </div>


            {{-- Booking Summary Sidebar --}}

            <aside class="booking-sidebar">

                <div class="boarding-pass">

                    <div class="boarding-header">

                        <small>CMJ Q</small>

                        <h2 data-en="Your visit pass"
                            data-ar="بطاقة زيارتك">

                            Your visit pass

                        </h2>

                        <span data-en="Children's Museum Jordan"
                              data-ar="متحف الأطفال الأردن">

                            Children's Museum Jordan

                        </span>

                    </div>

                    <div class="boarding-body">

                        {{-- Visit Date --}}

                        <div class="boarding-field">

                            <small data-en="VISIT DATE"
                                   data-ar="تاريخ الزيارة">

                                VISIT DATE

                            </small>

                            <b id="selected-date" dir="auto">
                                &mdash;
                            </b>

                        </div>


                        {{-- Visit Time --}}

                        <div class="boarding-field">

                            <small data-en="TIME"
                                   data-ar="وقت الزيارة">

                                TIME

                            </small>

                            <b id="selected-time" dir="auto">
                                &mdash;
                            </b>

                        </div>


                        {{-- Visitors --}}

                        <div class="boarding-field">

                            <small data-en="TOTAL VISITORS"
                                   data-ar="إجمالي الزوار">

                                TOTAL VISITORS

                            </small>

                            <b id="total-visitors">0</b>

                        </div>


                        {{-- Selected Tickets --}}

                        <div class="selected-tickets"
                             id="selected-tickets">

                        </div>


                        {{-- Capacity Warning --}}

                        <div class="capacity-warning"
                             id="capacity-warning"
                             hidden>

                            <span data-en="The number of visitors exceeds the available capacity."
                                  data-ar="عدد الزوار يتجاوز السعة المتاحة.">

                                The number of visitors exceeds the available capacity.

                            </span>

                        </div>

                    </div>


                    {{-- Estimated Total --}}

                    <div class="boarding-total">

                        <span data-en="Estimated total"
                              data-ar="الإجمالي المتوقع">

                            Estimated total

                        </span>

                        <div>

                            <b id="booking-total">0.000</b>

                            <small data-en="JOD"
                                   data-ar="د.أ">

                                JOD

                            </small>

                        </div>

                    </div>


                    {{-- Continue Button --}}

                    <div class="boarding-actions">

                        <button type="submit"
                                id="continue-booking"
                                class="booking-btn"
                                @disabled($timeSlots->isEmpty() || $ticketTypes->isEmpty())>

                            <span data-en="Continue to Summary"
                                  data-ar="المتابعة إلى ملخص الحجز">

                                Continue to Summary

                            </span>

                            <span class="flip-rtl">
                                &rarr;
                            </span>

                        </button>

                    </div>

                </div>

                <div class="booking-tip">

                    <span>&#10022;</span>

                    <p data-en="One booking, one adventure together."
                       data-ar="حجز واحد ومغامرة مشتركة.">

                        One booking, one adventure together.

                    </p>

                </div>

            </aside>

        </div>

    </form>

</div>

@endsection

@push('scripts')

    <script src="{{ asset('js/visitor/booking.js') }}"></script>

@endpush
