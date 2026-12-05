
@extends('layouts.visitor')

@section('title', 'Payment')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/checkout.css') }}">
@endpush

@section('content')

<div class="checkout-page">

    <div class="checkout-heading">

        <h1 data-en="Complete your payment"
            data-ar="أكمل عملية الدفع">
            Complete your payment
        </h1>

        <p data-en="One last step to confirm your museum visit."
           data-ar="خطوة أخيرة لتأكيد زيارتك للمتحف.">
            One last step to confirm your museum visit.
        </p>

    </div>

    <!-- Booking Steps -->

    <div class="checkout-steps">

        <div class="checkout-step done">
            <b>✓</b>
            <span data-en="Book a Visit" data-ar="احجز زيارة">
                Book a Visit
            </span>
        </div>

        <div class="checkout-step done">
            <b>✓</b>
            <span data-en="Booking Summary" data-ar="ملخص الحجز">
                Booking Summary
            </span>
        </div>

        <div class="checkout-step current">
            <b>03</b>
            <span data-en="Payment" data-ar="الدفع">
                Payment
            </span>
        </div>

        <div class="checkout-step">
            <b>04</b>
            <span data-en="Your Ticket" data-ar="تذكرتك">
                Your Ticket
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

    <div class="checkout-layout">

        <div class="checkout-main">

            <!-- Reservation Time -->

            <div class="reservation-notice">

                <div class="reservation-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="12" cy="12" r="9"/>

                        <path d="M12 7v5l3 2"/>

                    </svg>

                </div>

                <div>

                    <h3 data-en="Your visit is temporarily reserved"
                        data-ar="تم حجز زيارتك مؤقتًا">
                        Your visit is temporarily reserved
                    </h3>

                    <p>

                        <span data-en="Reservation expires at:"
                              data-ar="ينتهي الحجز المؤقت في:">
                            Reservation expires at:
                        </span>

                        <strong>
                            {{ $booking->payment_expires_at->format('d M Y - h:i A') }}
                        </strong>

                    </p>

                    <p data-en="Please start payment as soon as possible."
                       data-ar="يرجى بدء عملية الدفع في أقرب وقت.">
                        Please start payment as soon as possible.
                    </p>

                </div>

            </div>


            <!-- Booking Details -->

            <section class="checkout-panel">

                <div class="checkout-panel-heading">

                    <h2 data-en="Booking details"
                        data-ar="تفاصيل الحجز">
                        Booking details
                    </h2>

                    <span class="checkout-status"
                          data-en="Pending payment"
                          data-ar="بانتظار الدفع">
                        Pending payment
                    </span>

                </div>

                <div class="checkout-details">

                    <div class="checkout-detail booking-reference">

                        <small data-en="Booking number"
                               data-ar="رقم الحجز">
                            Booking number
                        </small>

                        <strong>
                            {{ $booking->booking_number }}
                        </strong>

                    </div>

                    <div class="checkout-detail">

                        <small data-en="Visit date"
                               data-ar="تاريخ الزيارة">
                            Visit date
                        </small>

                        <strong>
                            {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('d M Y') }}
                        </strong>

                    </div>

                    <div class="checkout-detail">

                        <small data-en="Visit time"
                               data-ar="وقت الزيارة">
                            Visit time
                        </small>

                        <strong>

                            {{ \Carbon\Carbon::parse($booking->timeSlot->start_at)->format('h:i A') }}

                            –

                            {{ \Carbon\Carbon::parse($booking->timeSlot->end_at)->format('h:i A') }}

                        </strong>

                    </div>

                    <div class="checkout-detail">

                        <small data-en="Total visitors"
                               data-ar="عدد الزوار">
                            Total visitors
                        </small>

                        <strong>
                            {{ $booking->visitor_count }}
                        </strong>

                    </div>

                </div>

            </section>


            <!-- Tickets -->

            <section class="checkout-panel">

                <div class="checkout-panel-heading">

                    <h2 data-en="Your tickets"
                        data-ar="تذاكرك">
                        Your tickets
                    </h2>

                </div>

                <div class="checkout-table-wrapper">

                    <table class="checkout-table">

                        <thead>

                            <tr>

                                <th data-en="Ticket" data-ar="التذكرة">
                                    Ticket
                                </th>

                                <th data-en="Quantity" data-ar="العدد">
                                    Quantity
                                </th>

                                <th data-en="Subtotal" data-ar="المجموع">
                                    Subtotal
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($booking->bookingTickets as $ticket)

                                <tr>

                                    <td>
                                        {{ $ticket->ticketType->name ?? 'Ticket' }}
                                    </td>

                                    <td>
                                        {{ $ticket->quantity }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ number_format($ticket->subtotal, 3) }} JOD
                                        </strong>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </section>

            <a href="{{ route('visitor.my-bookings.index') }}"
               class="checkout-back">

                <span class="flip-rtl">←</span>

                <span data-en="My Bookings"
                      data-ar="حجوزاتي">
                    My Bookings
                </span>

            </a>

        </div>


        <!-- Payment Summary -->

        <aside class="checkout-sidebar">

            <div class="payment-panel">

                <h2 data-en="Payment summary"
                    data-ar="ملخص الدفع">
                    Payment summary
                </h2>

                <div class="payment-items">

                    @foreach($booking->bookingTickets as $ticket)

                        <div class="payment-row">

                            <span>

                                {{ $ticket->quantity }}

                                ×

                                {{ $ticket->ticketType->name ?? 'Ticket' }}

                            </span>

                            <strong>
                                {{ number_format($ticket->subtotal, 3) }} JOD
                            </strong>

                        </div>

                    @endforeach

                </div>

                <div class="payment-total">

                    <span data-en="Amount to pay"
                          data-ar="المبلغ المطلوب">
                        Amount to pay
                    </span>

                    <div>

                        <b>
                            {{ number_format($booking->total_price, 3) }}
                        </b>

                        <small>JOD</small>

                    </div>

                </div>

                <form action="{{ route('visitor.booking.pay', $booking->id) }}"
                      method="POST">

                    @csrf

                    <button type="submit"
                            class="checkout-pay">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <rect x="5" y="10"
                                  width="14" height="11"
                                  rx="2"/>

                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                        </svg>

                        <span data-en="Pay with Stripe"
                              data-ar="الدفع عبر Stripe">
                            Pay with Stripe
                        </span>

                    </button>

                </form>

                <div class="payment-secure">

                    <span data-en="Secure payment powered by"
                          data-ar="دفع آمن بواسطة">
                        Secure payment powered by
                    </span>

                    <b>stripe</b>

                </div>

            </div>

        </aside>

    </div>

</div>

@endsection
