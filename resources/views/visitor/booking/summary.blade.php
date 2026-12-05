
@extends('layouts.visitor')

@section('title', 'Booking Summary')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/summary.css') }}">
@endpush

@section('content')

@php

    $ticketNames = [
        'Resident Families' => 'العائلات المقيمة',
        'Non-Resident' => 'غير المقيمين',
        'Children Under 1 Year' => 'الأطفال دون عمر السنة',
        'Organized Groups' => 'المجموعات المنظمة',
    ];

    $start = \Carbon\Carbon::parse($slot->start_at);

    $end = \Carbon\Carbon::parse($slot->end_at);

    $dateEn = $start->format('l, d M Y');

    $dateAr = $start->copy()
        ->locale('ar')
        ->translatedFormat('l، d F Y');

    $arabicTime = function ($date) {

        return $date->format('h:i')
            . ($date->format('A') === 'AM'
                ? ' صباحاً'
                : ' مساءً');

    };

    $timeEn = $start->format('h:i A')
        . ' - '
        . $end->format('h:i A');

    $timeAr = $arabicTime($start)
        . ' - '
        . $arabicTime($end);

@endphp

<div class="summary-page">

    {{-- Page Heading --}}

    <div class="summary-heading">

        <span class="eyebrow"
              data-en="Almost there"
              data-ar="اقتربنا من النهاية">

            Almost there

        </span>

        <h1 data-en="Booking Summary"
            data-ar="ملخص الحجز">

            Booking Summary

        </h1>

        <p data-en="Make sure everything looks right before confirming."
           data-ar="تأكد من تفاصيل الحجز قبل التأكيد.">

            Make sure everything looks right before confirming.

        </p>

    </div>


    {{-- Booking Steps --}}

    <div class="summary-steps">

        <div class="summary-step done">

            <b>&#10003;</b>

            <span data-en="Book a Visit"
                  data-ar="احجز زيارة">

                Book a Visit

            </span>

        </div>

        <div class="summary-step current">

            <b>02</b>

            <span data-en="Booking Summary"
                  data-ar="ملخص الحجز">

                Booking Summary

            </span>

        </div>

        <div class="summary-step">

            <b>03</b>

            <span data-en="Payment"
                  data-ar="الدفع">

                Payment

            </span>

        </div>

        <div class="summary-step">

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

    <form action="{{ route('visitor.booking.store') }}"
          method="POST">

        @csrf

        <input type="hidden"
               name="time_slot_id"
               value="{{ $slot->id }}">

        @foreach($bookingTickets as $ticket)

            <input type="hidden"
                   name="tickets[{{ $ticket['ticket_type_id'] }}]"
                   value="{{ $ticket['quantity'] }}">

        @endforeach

        <div class="summary-layout">

            <div class="summary-main">

                {{-- Visit Details --}}

                <section class="summary-panel">

                    <div class="summary-panel-heading">

                        <h2 data-en="Visit details"
                            data-ar="تفاصيل الزيارة">

                            Visit details

                        </h2>

                    </div>

                    <div class="summary-visit">

                        <div class="summary-date">

                            <small data-en="{{ $start->format('M') }}"
                                   data-ar="{{ $start->copy()->locale('ar')->translatedFormat('M') }}">

                                {{ $start->format('M') }}

                            </small>

                            <b>

                                {{ $start->format('d') }}

                            </b>

                            <span>

                                {{ $start->format('Y') }}

                            </span>

                        </div>

                        <div class="summary-visit-info">

                            <h3 data-en="{{ $dateEn }}"
                                data-ar="{{ $dateAr }}">

                                {{ $dateEn }}

                            </h3>

                            <p dir="auto"
                               data-en="{{ $timeEn }}"
                               data-ar="{{ $timeAr }}">

                                {{ $timeEn }}

                            </p>

                            <span class="summary-visitors">

                                {{ $visitorCount }}

                                <span data-en="Visitors"
                                      data-ar="زوار">

                                    Visitors

                                </span>

                            </span>

                        </div>

                    </div>

                </section>


                {{-- Selected Tickets --}}

                <section class="summary-panel">

                    <div class="summary-panel-heading">

                        <h2 data-en="Selected tickets"
                            data-ar="التذاكر المختارة">

                            Selected tickets

                        </h2>

                    </div>

                    <div class="summary-table-wrapper">

                        <table class="summary-table">

                            <thead>

                                <tr>

                                    <th data-en="Ticket"
                                        data-ar="التذكرة">

                                        Ticket

                                    </th>

                                    <th data-en="Quantity"
                                        data-ar="العدد">

                                        Quantity

                                    </th>

                                    <th data-en="Unit price"
                                        data-ar="سعر التذكرة">

                                        Unit price

                                    </th>

                                    <th data-en="Subtotal"
                                        data-ar="المجموع">

                                        Subtotal

                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($bookingTickets as $ticket)

                                    <tr>

                                        <td data-en="{{ $ticket['name'] }}"
                                            data-ar="{{ $ticketNames[$ticket['name']] ?? $ticket['name'] }}">

                                            {{ $ticket['name'] }}

                                        </td>

                                        <td>

                                            {{ $ticket['quantity'] }}

                                        </td>

                                        <td>

                                            {{ number_format($ticket['unit_price'], 3) }}

                                            <span data-en="JOD"
                                                  data-ar="د.أ">

                                                JOD

                                            </span>

                                        </td>

                                        <td>

                                            <strong>

                                                {{ number_format($ticket['subtotal'], 3) }}

                                                <span data-en="JOD"
                                                      data-ar="د.أ">

                                                    JOD

                                                </span>

                                            </strong>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </section>


                {{-- Back Button --}}

                <a href="{{ route('visitor.booking.index', ['time_slot_id' => $slot->id]) }}"
                   class="summary-back">

                    <span class="flip-rtl">
                        &larr;
                    </span>

                    <span data-en="Back to booking"
                          data-ar="العودة إلى الحجز">

                        Back to booking

                    </span>

                </a>

            </div>


            {{-- Order Summary --}}

            <aside class="summary-sidebar">

                <div class="summary-order">

                    <h2 data-en="Order summary"
                        data-ar="ملخص الطلب">

                        Order summary

                    </h2>

                    <div class="summary-order-items">

                        @foreach($bookingTickets as $ticket)

                            <div class="summary-order-row">

                                <span>

                                    {{ $ticket['quantity'] }}

                                    &times;

                                    <span data-en="{{ $ticket['name'] }}"
                                          data-ar="{{ $ticketNames[$ticket['name']] ?? $ticket['name'] }}">

                                        {{ $ticket['name'] }}

                                    </span>

                                </span>

                                <strong>

                                    {{ number_format($ticket['subtotal'], 3) }}

                                    <span data-en="JOD"
                                          data-ar="د.أ">

                                        JOD

                                    </span>

                                </strong>

                            </div>

                        @endforeach

                    </div>


                    {{-- Total Visitors --}}

                    <div class="summary-order-row summary-count">

                        <span data-en="Total visitors"
                              data-ar="إجمالي الزوار">

                            Total visitors

                        </span>

                        <strong>

                            {{ $visitorCount }}

                        </strong>

                    </div>


                    {{-- Total Amount --}}

                    <div class="summary-total">

                        <span data-en="Total amount"
                              data-ar="المبلغ الإجمالي">

                            Total amount

                        </span>

                        <div>

                            <b>

                                {{ number_format($totalPrice, 3) }}

                            </b>

                            <small data-en="JOD"
                                   data-ar="د.أ">

                                JOD

                            </small>

                        </div>

                    </div>


                    {{-- Free Booking --}}

                    @if($totalPrice == 0)

                        <p class="summary-note"
                           data-en="No payment is required for this booking."
                           data-ar="لا يتطلب هذا الحجز أي دفعة مالية.">

                            No payment is required for this booking.

                        </p>

                    @endif


                    {{-- Confirm Button --}}

                    <button type="submit"
                            class="summary-confirm">

                        <span data-en="Confirm and Continue"
                              data-ar="تأكيد ومتابعة">

                            Confirm and Continue

                        </span>

                        <span class="flip-rtl">
                            &rarr;
                        </span>

                    </button>

                </div>

            </aside>

        </div>

    </form>

</div>

@endsection
