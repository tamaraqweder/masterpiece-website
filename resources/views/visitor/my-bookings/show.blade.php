
@extends('layouts.visitor')

@section('title', 'Booking Details')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/my-bookings.css') }}">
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

@endphp

<div class="booking-container visitor-page my-bookings-page">

    <h1 data-en="Booking Details"
        data-ar="تفاصيل الحجز">
        Booking Details
    </h1>

    <p data-en="All the information about your museum visit."
       data-ar="جميع المعلومات المتعلقة بزيارتك للمتحف.">
        All the information about your museum visit.
    </p>

    @if(session('error'))
    <div data-cmj-popup="error" hidden>
        {{ session('error') }}
    </div>
@endif


    <!-- Booking Information -->

    <div class="booking-details">

        <h2 dir="ltr"
            style="overflow-wrap: anywhere;">
            {{ $booking->booking_number }}
        </h2>

        <p>

            <strong data-en="Status:"
                    data-ar="الحالة:">
                Status:
            </strong>

            <span data-en="{{ ucfirst($booking->status) }}"
                  data-ar="{{ $statusTranslations[$booking->status] ?? $booking->status }}">

                {{ ucfirst($booking->status) }}

            </span>

        </p>

        <p>

            <strong data-en="Booking Date:"
                    data-ar="تاريخ الحجز:">
                Booking Date:
            </strong>

            <span data-en="{{ $booking->created_at->format('d M Y') }}"
                  data-ar="{{ $formatArabicDate($booking->created_at) }}">

                {{ $booking->created_at->format('d M Y') }}

            </span>

        </p>

        @if($booking->timeSlot)

            @php

                $startTime = \Carbon\Carbon::parse(
                    $booking->timeSlot->start_at
                );

                $endTime = \Carbon\Carbon::parse(
                    $booking->timeSlot->end_at
                );

            @endphp

            <p>

                <strong data-en="Visit Date:"
                        data-ar="تاريخ الزيارة:">
                    Visit Date:
                </strong>

                <span data-en="{{ $startTime->format('d M Y') }}"
                      data-ar="{{ $formatArabicDate($startTime) }}">

                    {{ $startTime->format('d M Y') }}

                </span>

            </p>

            <p>

                <strong data-en="Visit Time:"
                        data-ar="وقت الزيارة:">
                    Visit Time:
                </strong>

                <span data-en="{{ $startTime->format('h:i A') }} - {{ $endTime->format('h:i A') }}"
                      data-ar="{{ $formatArabicTime($startTime) }} - {{ $formatArabicTime($endTime) }}">

                    {{ $startTime->format('h:i A') }}
                    -
                    {{ $endTime->format('h:i A') }}

                </span>

            </p>

        @else

            <p data-en="Visit time is unavailable."
               data-ar="وقت الزيارة غير متاح.">

                Visit time is unavailable.

            </p>

        @endif

        <p>

            <strong data-en="Visitors:"
                    data-ar="عدد الزوار:">
                Visitors:
            </strong>

            {{ $booking->visitor_count }}

        </p>

        <p>

            <strong data-en="Total:"
                    data-ar="المبلغ الإجمالي:">
                Total:
            </strong>

            {{ number_format($booking->total_price, 3) }}

            <span data-en="JOD"
                  data-ar="د.أ">
                JOD
            </span>

        </p>

    </div>


    <!-- Tickets -->

    <div class="booking-details">

        <h2 data-en="Tickets"
            data-ar="التذاكر">
            Tickets
        </h2>

        <div class="table-scroll">

            <table class="booking-table">

                <thead>

                    <tr>

                        <th data-en="Ticket Type"
                            data-ar="نوع التذكرة">
                            Ticket Type
                        </th>

                        <th data-en="Quantity"
                            data-ar="العدد">
                            Quantity
                        </th>

                        <th data-en="Unit Price"
                            data-ar="سعر التذكرة">
                            Unit Price
                        </th>

                        <th data-en="Subtotal"
                            data-ar="المجموع الفرعي">
                            Subtotal
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($booking->bookingTickets as $ticket)

                        @php

                            $ticketName = $ticket->ticketType?->name
                                ?? 'Unavailable Ticket';

                        @endphp

                        <tr>

                            <td>

                                <span data-en="{{ $ticketName }}"
                                      data-ar="{{ $ticketTranslations[$ticketName] ?? $ticketName }}">

                                    {{ $ticketName }}

                                </span>

                            </td>

                            <td>
                                {{ $ticket->quantity }}
                            </td>

                            <td>

                                {{ number_format($ticket->unit_price, 3) }}

                                <span data-en="JOD"
                                      data-ar="د.أ">
                                    JOD
                                </span>

                            </td>

                            <td>

                                {{ number_format($ticket->subtotal, 3) }}

                                <span data-en="JOD"
                                      data-ar="د.أ">
                                    JOD
                                </span>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>


    <!-- Payment Details -->

    <div class="booking-details">

        <h2 data-en="Payment Details"
            data-ar="تفاصيل الدفع">
            Payment Details
        </h2>

        @if($booking->total_price == 0)

            <p data-en="Free Booking — No payment required."
               data-ar="حجز مجاني — لا يتطلب الدفع.">

                Free Booking — No payment required.

            </p>

        @else

            @forelse($booking->payments as $payment)

                <p>

                    <strong data-en="Amount:"
                            data-ar="المبلغ:">
                        Amount:
                    </strong>

                    {{ number_format($payment->amount, 3) }}

                    <span data-en="{{ $payment->currency }}"
                          data-ar="{{ strtoupper($payment->currency) === 'JOD' ? 'د.أ' : $payment->currency }}">

                        {{ $payment->currency }}

                    </span>

                </p>

                <p>

                    <strong data-en="Payment Status:"
                            data-ar="حالة الدفع:">
                        Payment Status:
                    </strong>

                    <span data-en="{{ ucfirst($payment->status) }}"
                          data-ar="{{ $paymentTranslations[$payment->status] ?? $payment->status }}">

                        {{ ucfirst($payment->status) }}

                    </span>

                </p>

                @if($payment->paid_at)

                    <p>

                        <strong data-en="Paid At:"
                                data-ar="تاريخ ووقت الدفع:">
                            Paid At:
                        </strong>

                        <span data-en="{{ $payment->paid_at->format('d M Y, h:i A') }}"
                              data-ar="{{ $formatArabicDate($payment->paid_at) }}، {{ $formatArabicTime($payment->paid_at) }}">

                            {{ $payment->paid_at->format('d M Y, h:i A') }}

                        </span>

                    </p>

                @endif

            @empty

                <p data-en="No payment recorded."
                   data-ar="لا توجد عملية دفع مسجلة.">

                    No payment recorded.

                </p>

            @endforelse

        @endif

    </div>


    <!-- QR Code -->

    @if(in_array($booking->status, ['confirmed', 'waiting', 'inside'])
        && $booking->qr_code_token)

        <div class="booking-details">

            <div class="qr-container">

                <h2 data-en="Your QR Code"
                    data-ar="رمز الدخول الخاص بك">
                    Your QR Code
                </h2>

                <img src="{{ route('visitor.booking.qr-code', $booking->id) }}"
                     alt="Booking QR Code"
                     data-label-en="Booking QR Code"
                     data-label-ar="رمز الاستجابة السريعة للحجز">

                <p data-en="Present this QR Code at the museum entrance."
                   data-ar="يرجى إبراز رمز الدخول عند مدخل المتحف.">

                    Present this QR Code at the museum entrance.

                </p>

            </div>

        </div>

    @endif


    <!-- Payment deadline notice -->
@if($booking->status === 'pending'
    && $booking->payment_expires_at
    && $booking->payment_expires_at->gt(now())
    && !$booking->payments->contains('status', 'paid'))

    <div class="payment-deadline-notice"
         style="margin: 15px 0; padding: 14px; border-radius: 8px; background: #fff4df; color: #76521b; line-height: 1.7;"
         data-en="Please complete your payment within 45 minutes of booking. If the deadline expires without payment, your booking will be automatically cancelled and the reserved seats will become available again."
         data-ar="يرجى إتمام الدفع خلال 45 دقيقة من وقت الحجز. إذا انتهت المهلة دون إتمام الدفع، سيتم إلغاء الحجز تلقائياً وإتاحة المقاعد لزوار آخرين.">
        Please complete your payment within 45 minutes of booking.
        If the deadline expires without payment, your booking will be automatically cancelled and the reserved seats will become available again.
    </div>
@endif

<!-- Pay Now -->
@if($booking->status === 'pending'
    && $booking->payments->contains('status', 'pending')
    && $booking->payment_expires_at
    && $booking->payment_expires_at->gt(now()))

    <a href="{{ route('visitor.booking.checkout', $booking->id) }}"
       class="booking-btn"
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
                    class="btn danger"
                    data-en="Cancel Booking"
                    data-ar="إلغاء الحجز">

                Cancel Booking

            </button>

        </form>

    @endif


    <!-- Back Button -->

    <a href="{{ route('visitor.my-bookings.index') }}"
       class="booking-back"
       data-en="← Back to My Bookings"
       data-ar="العودة إلى حجوزاتي →">

        ← Back to My Bookings

    </a>

</div>

@endsection
