@extends('layouts.visitor')

@section('title', 'Booking Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
@endpush

@section('content')

@php
    $statusTranslations = [
        'pending' => 'قيد الانتظار',
        'confirmed' => 'مؤكد',
        'waiting' => 'في قائمة الانتظار',
        'inside' => 'داخل المتحف',
        'completed' => 'مكتمل',
        'cancelled' => 'ملغى',
        'absent' => 'لم يحضر',
    ];

    $paymentTranslations = [
        'pending' => 'قيد الانتظار',
        'paid' => 'تم الدفع',
        'failed' => 'فشل الدفع',
        'cancelled' => 'ملغى',
    ];

    $ticketTranslations = [
        'Resident Families' => 'العائلات المقيمة',
        'Non-Resident' => 'غير المقيمين',
        'Children Under 1 Year' => 'الأطفال دون عمر السنة',
        'Organized Groups' => 'المجموعات المنظمة',
        'Unavailable Ticket' => 'تذكرة غير متاحة',
    ];

    $formatArabicDate = function ($date) {
        return \Carbon\Carbon::parse($date)
            ->locale('ar')
            ->translatedFormat('d F Y');
    };

    $formatArabicTime = function ($date) {
        $time = \Carbon\Carbon::parse($date)->setTimezone('Asia/Amman');

        return $time->format('h:i') .
            ($time->format('A') === 'AM' ? ' صباحاً' : ' مساءً');
    };

    // Journey steps — display only, derived from the existing status.
    $journey = [
        ['pending', 'Booked', 'تم الحجز'],
        ['confirmed', 'Confirmed', 'مؤكد'],
        ['inside', 'Inside', 'داخل المتحف'],
        ['completed', 'Completed', 'مكتمل'],
    ];
    $order = ['pending' => 0, 'confirmed' => 1, 'waiting' => 1, 'inside' => 2, 'completed' => 3];
    $reached = $order[$booking->status] ?? -1;
    $hasQr = in_array($booking->status, ['confirmed', 'waiting', 'inside']) && $booking->qr_code_token;
@endphp

<div class="vk-page vk-booking-show">

    @if(session('error'))
        <div data-cmj-popup="error" hidden>
            {{ session('error') }}
        </div>
    @endif

    <div class="vk-body vk-body--narrow">

        <!-- Back Button -->
        <a href="{{ route('visitor.my-bookings.index') }}"
           class="vk-back"
           data-en="← Back to My Bookings"
           data-ar="العودة إلى حجوزاتي →">
            ← Back to My Bookings
        </a>

        <header class="vk-show-head">
            <p class="vk-script" data-en="Your ticket" data-ar="تذكرتك">Your ticket</p>
            <h1 data-en="Booking Details" data-ar="تفاصيل الحجز">Booking Details</h1>
            <p class="vk-lead"
               data-en="All the information about your museum visit."
               data-ar="جميع المعلومات المتعلقة بزيارتك للمتحف.">
                All the information about your museum visit.
            </p>
        </header>

        <!-- Big ticket -->
        <article class="vk-bigticket" data-status="{{ $booking->status }}">

            <div class="vk-bigticket-photo" aria-hidden="true">
                <img src="{{ asset('landing/images/museum.png') }}" alt="">
                <span class="vk-bigticket-brand">CMJ Q</span>
            </div>

            <div class="vk-bigticket-main">

                <div class="vk-pass-top">
                    <span class="vk-status" data-status="{{ $booking->status }}">
                        <i aria-hidden="true"></i>
                        <span data-en="{{ ucfirst($booking->status) }}"
                              data-ar="{{ $statusTranslations[$booking->status] ?? $booking->status }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </span>
                </div>

                <h2 class="vk-bignum" dir="ltr">{{ $booking->booking_number }}</h2>

                <dl class="vk-grid-facts">

                    @if($booking->timeSlot)
                        @php
                            $startTime = \Carbon\Carbon::parse($booking->timeSlot->start_at);
                            $endTime = \Carbon\Carbon::parse($booking->timeSlot->end_at);
                        @endphp

                        <div class="vk-fact-wide">
                            <dt data-en="Visit Date:" data-ar="تاريخ الزيارة:">Visit Date:</dt>
                            <dd data-en="{{ $startTime->format('d M Y') }}"
                                data-ar="{{ $formatArabicDate($startTime) }}">
                                {{ $startTime->format('d M Y') }}
                            </dd>
                        </div>

                        <div class="vk-fact-wide">
                            <dt data-en="Visit Time:" data-ar="وقت الزيارة:">Visit Time:</dt>
                            <dd data-en="{{ $startTime->format('h:i A') }} - {{ $endTime->format('h:i A') }}"
                                data-ar="{{ $formatArabicTime($startTime) }} - {{ $formatArabicTime($endTime) }}">
                                {{ $startTime->format('h:i A') }} - {{ $endTime->format('h:i A') }}
                            </dd>
                        </div>
                    @else
                        <div class="vk-fact-wide">
                            <dd data-en="Visit time is unavailable."
                                data-ar="وقت الزيارة غير متاح.">
                                Visit time is unavailable.
                            </dd>
                        </div>
                    @endif

                    <div>
                        <dt data-en="Visitors:" data-ar="عدد الزوار:">Visitors:</dt>
                        <dd>{{ $booking->visitor_count }}</dd>
                    </div>

                    <div>
                        <dt data-en="Total:" data-ar="المبلغ الإجمالي:">Total:</dt>
                        <dd>
                            {{ number_format($booking->total_price, 3) }}
                            <span data-en="JOD" data-ar="د.أ">JOD</span>
                        </dd>
                    </div>

                    <div>
                        <dt data-en="Booking Date:" data-ar="تاريخ الحجز:">Booking Date:</dt>
                        <dd data-en="{{ $booking->created_at->format('d M Y') }}"
                            data-ar="{{ $formatArabicDate($booking->created_at) }}">
                            {{ $booking->created_at->format('d M Y') }}
                        </dd>
                    </div>

                </dl>

            </div>

            <!-- QR stub -->
            <div class="vk-bigticket-stub {{ $hasQr ? 'has-qr' : '' }}">
                @if($hasQr)
                    <h2 data-en="Your QR Code" data-ar="رمز الدخول الخاص بك">Your QR Code</h2>
                    <img src="{{ route('visitor.booking.qr-code', $booking->id) }}"
                         alt="Booking QR Code"
                         data-label-en="Booking QR Code"
                         data-label-ar="رمز الاستجابة السريعة للحجز">
                    <p data-en="Present this QR Code at the museum entrance."
                       data-ar="يرجى إبراز رمز الدخول عند مدخل المتحف.">
                        Present this QR Code at the museum entrance.
                    </p>
                @else
                    <div class="vk-stub-mark" aria-hidden="true">Q</div>
                @endif
            </div>

        </article>

        <!-- Journey (visual only) -->
        @if(! in_array($booking->status, ['cancelled', 'absent']))
            <ol class="vk-journey" aria-hidden="true">
                @foreach($journey as $i => [$key, $en, $ar])
                    <li class="{{ $i <= $reached ? 'is-done' : '' }} {{ $i === $reached ? 'is-now' : '' }}">
                        <i></i>
                        <span data-en="{{ $en }}" data-ar="{{ $ar }}">{{ $en }}</span>
                    </li>
                @endforeach
            </ol>
        @endif

        <!-- Payment deadline notice -->
        @if($booking->status === 'pending'
            && $booking->payment_expires_at
            && $booking->payment_expires_at->gt(now())
            && !$booking->payments->contains('status', 'paid'))
            <div class="vk-note vk-note--sun"
                 data-en="Please complete your payment within 45 minutes of booking. If the deadline expires without payment, your booking will be automatically cancelled and the reserved seats will become available again."
                 data-ar="يرجى إتمام الدفع خلال 45 دقيقة من وقت الحجز. إذا انتهت المهلة دون إتمام الدفع، سيتم إلغاء الحجز تلقائياً وإتاحة المقاعد لزوار آخرين.">
                Please complete your payment within 45 minutes of booking.
                If the deadline expires without payment, your booking will be automatically cancelled and the reserved seats will become available again.
            </div>
        @endif

        <div class="vk-actions">

            <!-- Pay Now -->
            @if($booking->status === 'pending'
                && $booking->payments->contains('status', 'pending')
                && $booking->payment_expires_at
                && $booking->payment_expires_at->gt(now()))
                <a href="{{ route('visitor.booking.checkout', $booking->id) }}"
                   class="vk-btn vk-btn--sun"
                   data-en="Pay Now"
                   data-ar="ادفع الآن">
                    Pay Now
                </a>
            @endif

            <!-- Cancel Booking -->
            @if($booking->status === 'pending' && $booking->payments->isEmpty())
                <form method="POST"
                      action="{{ route('visitor.my-bookings.cancel', $booking->id) }}"
                      data-confirm-en="Are you sure you want to cancel this booking?"
                      data-confirm-ar="هل أنت متأكد من رغبتك في إلغاء هذا الحجز؟">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="vk-btn vk-btn--danger"
                            data-en="Cancel Booking"
                            data-ar="إلغاء الحجز">
                        Cancel Booking
                    </button>
                </form>
            @endif

        </div>

        <div class="vk-split">

            <!-- Tickets (receipt) -->
            <section class="vk-receipt">
                <h2 data-en="Tickets" data-ar="التذاكر">Tickets</h2>

                <div class="vk-table-scroll">
                    <table class="vk-table">
                        <thead>
                            <tr>
                                <th data-en="Ticket Type" data-ar="نوع التذكرة">Ticket Type</th>
                                <th data-en="Quantity" data-ar="العدد">Quantity</th>
                                <th data-en="Unit Price" data-ar="سعر التذكرة">Unit Price</th>
                                <th data-en="Subtotal" data-ar="المجموع الفرعي">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->bookingTickets as $ticket)
                                @php
                                    $ticketName = $ticket->ticketType?->name ?? 'Unavailable Ticket';
                                @endphp
                                <tr>
                                    <td>
                                        <span data-en="{{ $ticketName }}"
                                              data-ar="{{ $ticketTranslations[$ticketName] ?? $ticketName }}">
                                            {{ $ticketName }}
                                        </span>
                                    </td>
                                    <td>×{{ $ticket->quantity }}</td>
                                    <td>
                                        {{ number_format($ticket->unit_price, 3) }}
                                        <span data-en="JOD" data-ar="د.أ">JOD</span>
                                    </td>
                                    <td>
                                        {{ number_format($ticket->subtotal, 3) }}
                                        <span data-en="JOD" data-ar="د.أ">JOD</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="vk-receipt-total">
                    <span data-en="Total:" data-ar="المبلغ الإجمالي:">Total:</span>
                    <b>
                        {{ number_format($booking->total_price, 3) }}
                        <span data-en="JOD" data-ar="د.أ">JOD</span>
                    </b>
                </div>
            </section>

            <!-- Payment Details -->
            <section class="vk-panel">
                <h2 data-en="Payment Details" data-ar="تفاصيل الدفع">Payment Details</h2>

                @if($booking->total_price == 0)
                    <p class="vk-muted"
                       data-en="Free Booking — No payment required."
                       data-ar="حجز مجاني — لا يتطلب الدفع.">
                        Free Booking — No payment required.
                    </p>
                @else
                    @forelse($booking->payments as $payment)
                        <dl class="vk-rows">
                            <div>
                                <dt data-en="Amount:" data-ar="المبلغ:">Amount:</dt>
                                <dd>
                                    {{ number_format($payment->amount, 3) }}
                                    <span data-en="{{ $payment->currency }}"
                                          data-ar="{{ strtoupper($payment->currency) === 'JOD' ? 'د.أ' : $payment->currency }}">
                                        {{ $payment->currency }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt data-en="Payment Status:" data-ar="حالة الدفع:">Payment Status:</dt>
                                <dd>
                                    <span class="vk-status" data-status="{{ $payment->status }}">
                                        <i aria-hidden="true"></i>
                                        <span data-en="{{ ucfirst($payment->status) }}"
                                              data-ar="{{ $paymentTranslations[$payment->status] ?? $payment->status }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </span>
                                </dd>
                            </div>
                            @if($payment->paid_at)
                                <div>
                                    <dt data-en="Paid At:" data-ar="تاريخ ووقت الدفع:">Paid At:</dt>
                                    <dd data-en="{{ $payment->paid_at->format('d M Y, h:i A') }}"
                                        data-ar="{{ $formatArabicDate($payment->paid_at) }}، {{ $formatArabicTime($payment->paid_at) }}">
                                        {{ $payment->paid_at->format('d M Y, h:i A') }}
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    @empty
                        <p class="vk-muted"
                           data-en="No payment recorded."
                           data-ar="لا توجد عملية دفع مسجلة.">
                            No payment recorded.
                        </p>
                    @endforelse
                @endif
            </section>

        </div>

    </div>

</div>

@endsection
