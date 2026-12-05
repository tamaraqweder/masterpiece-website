
@extends('layouts.visitor')

@section('title', 'Booking Summary')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/summary.css') }}">
@endpush

@section('content')

<div class="summary-page">

    <div class="summary-heading">

        <span class="eyebrow"
              data-en="Almost there"
              data-ar="اقتربنا من النهاية">
            Almost there
        </span>

        <h1 data-en="Review your visit"
            data-ar="راجع تفاصيل زيارتك">
            Review your visit
        </h1>

        <p data-en="Make sure everything looks right before confirming."
           data-ar="تأكد من تفاصيل الحجز قبل التأكيد.">
            Make sure everything looks right before confirming.
        </p>

    </div>

    <!-- Booking Steps -->

    <div class="summary-steps">

        <div class="summary-step done">
            <b>✓</b>
            <span data-en="Plan your visit" data-ar="خطط لزيارتك">
                Plan your visit
            </span>
        </div>

        <div class="summary-step current">
            <b>02</b>
            <span data-en="Review" data-ar="مراجعة">
                Review
            </span>
        </div>

        <div class="summary-step">
            <b>03</b>
            <span data-en="Confirm" data-ar="تأكيد">
                Confirm
            </span>
        </div>

        <div class="summary-step">
            <b>04</b>
            <span data-en="Your ticket" data-ar="تذكرتك">
                Your ticket
            </span>
        </div>

    </div>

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

                <!-- Visit Details -->

                <section class="summary-panel">

                    <div class="summary-panel-heading">

                        <h2 data-en="Visit details"
                            data-ar="تفاصيل الزيارة">
                            Visit details
                        </h2>

                    </div>

                    <div class="summary-visit">

                        <div class="summary-date">

                            <small>
                                {{ \Carbon\Carbon::parse($slot->start_at)->format('M') }}
                            </small>

                            <b>
                                {{ \Carbon\Carbon::parse($slot->start_at)->format('d') }}
                            </b>

                            <span>
                                {{ \Carbon\Carbon::parse($slot->start_at)->format('Y') }}
                            </span>

                        </div>

                        <div class="summary-visit-info">

                            <h3>
                                {{ \Carbon\Carbon::parse($slot->start_at)->format('l, d M Y') }}
                            </h3>

                            <p>

                                {{ \Carbon\Carbon::parse($slot->start_at)->format('h:i A') }}

                                –

                                {{ \Carbon\Carbon::parse($slot->end_at)->format('h:i A') }}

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


                <!-- Selected Tickets -->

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

                                    <th data-en="Ticket" data-ar="التذكرة">
                                        Ticket
                                    </th>

                                    <th data-en="Quantity" data-ar="العدد">
                                        Quantity
                                    </th>

                                    <th data-en="Unit price" data-ar="سعر التذكرة">
                                        Unit price
                                    </th>

                                    <th data-en="Subtotal" data-ar="المجموع">
                                        Subtotal
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                @foreach($bookingTickets as $ticket)

                                    <tr>

                                        <td>
                                            {{ $ticket['name'] }}
                                        </td>

                                        <td>
                                            {{ $ticket['quantity'] }}
                                        </td>

                                        <td>
                                            {{ number_format($ticket['unit_price'], 3) }}
                                            JOD
                                        </td>

                                        <td>
                                            <strong>
                                                {{ number_format($ticket['subtotal'], 3) }}
                                                JOD
                                            </strong>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </section>

                <a href="{{ route('visitor.booking.index', ['time_slot_id' => $slot->id]) }}"
                   class="summary-back">

                    <span class="flip-rtl">←</span>

                    <span data-en="Back to booking"
                          data-ar="العودة إلى الحجز">
                        Back to booking
                    </span>

                </a>

            </div>


            <!-- Order Summary -->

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

                                    ×

                                    {{ $ticket['name'] }}

                                </span>

                                <strong>

                                    {{ number_format($ticket['subtotal'], 3) }}

                                    JOD

                                </strong>

                            </div>

                        @endforeach

                    </div>

                    <div class="summary-order-row summary-count">

                        <span data-en="Total visitors"
                              data-ar="عدد الزوار">
                            Total visitors
                        </span>

                        <strong>{{ $visitorCount }}</strong>

                    </div>

                    <div class="summary-total">

                        <span data-en="Total amount"
                              data-ar="المبلغ الإجمالي">
                            Total amount
                        </span>

                        <div>

                            <b>{{ number_format($totalPrice, 3) }}</b>

                            <small>JOD</small>

                        </div>

                    </div>

                    @if($totalPrice == 0)

                        <p class="summary-note"
                           data-en="No payment is required for this booking."
                           data-ar="لا يتطلب هذا الحجز أي دفعة مالية.">
                            No payment is required for this booking.
                        </p>

                    @endif

                    <button type="submit"
                            class="summary-confirm">

                        <span data-en="Confirm and Continue"
                              data-ar="تأكيد ومتابعة">
                            Confirm and Continue
                        </span>

                        <span class="flip-rtl">→</span>

                    </button>

                </div>

            </aside>

        </div>

    </form>

</div>

@endsection
