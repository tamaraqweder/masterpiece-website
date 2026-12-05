
@extends('layouts.visitor')

@section('title', 'Your Ticket')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/ticket.css') }}">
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

    $start = \Carbon\Carbon::parse(
        $booking->timeSlot->start_at
    );

    $dateEn = $start->format('d M Y');

    $dateAr = $start->copy()
        ->locale('ar')
        ->translatedFormat('d F Y');

    $timeEn = $start->format('h:i A');

    $timeAr = $start->format('h:i')
        . ($start->format('A') === 'AM'
            ? ' صباحاً'
            : ' مساءً');

@endphp

<div class="booking-container visitor-page ticket-page">

    <div class="booking-details result-card">

        {{-- Confirmed Booking --}}

        @if($booking->status === 'confirmed')

            <div class="result-icon success-icon">
                &#10003;
            </div>

            <h1 data-en="Booking Confirmed!"
                data-ar="تم تأكيد الحجز!">

                Booking Confirmed!

            </h1>

            @if($booking->total_price == 0)

                <p data-en="Your free booking has been confirmed successfully."
                   data-ar="تم تأكيد حجزك المجاني بنجاح.">

                    Your free booking has been confirmed successfully.

                </p>

            @else

                <p data-en="Your payment was completed successfully."
                   data-ar="تمت عملية الدفع بنجاح.">

                    Your payment was completed successfully.

                </p>

            @endif

            <p data-en="We look forward to welcoming you!"
               data-ar="نتطلع إلى استقبالكم في المتحف!">

                We look forward to welcoming you!

            </p>


        {{-- Pending Booking --}}

        @elseif($booking->status === 'pending')

            <div class="result-icon pending-icon">
                ...
            </div>

            <h1 data-en="Payment Processing"
                data-ar="جاري معالجة الدفع">

                Payment Processing

            </h1>

            <p data-en="We are waiting for payment confirmation."
               data-ar="نحن بانتظار تأكيد عملية الدفع.">

                We are waiting for payment confirmation.

            </p>

            <a href="{{ route('visitor.booking.success', $booking->id) }}"
               class="booking-back"
               data-en="Refresh Status"
               data-ar="تحديث حالة الحجز">

                Refresh Status

            </a>


        {{-- Cancelled Booking --}}

        @elseif($booking->status === 'cancelled')

            <h1 data-en="Booking Cancelled"
                data-ar="تم إلغاء الحجز">

                Booking Cancelled

            </h1>

            <p data-en="This booking is no longer active."
               data-ar="هذا الحجز لم يعد فعالاً.">

                This booking is no longer active.

            </p>

            <p data-en="If you completed a payment, please contact support."
               data-ar="إذا أتممت عملية الدفع، يرجى التواصل مع الدعم.">

                If you completed a payment, please contact support.

            </p>

        @else

            <h1 data-en="Booking Details"
                data-ar="تفاصيل الحجز">

                Booking Details

            </h1>

        @endif


        {{-- Booking Details --}}

        <div class="result-details">

            <p>

                <strong data-en="Booking Number:"
                        data-ar="رقم الحجز:">

                    Booking Number:

                </strong>

                <span dir="ltr"
                      style="overflow-wrap: anywhere;">

                    {{ $booking->booking_number }}

                </span>

            </p>

            <p>

                <strong data-en="Status:"
                        data-ar="حالة الحجز:">

                    Status:

                </strong>

                <span data-en="{{ ucfirst($booking->status) }}"
                      data-ar="{{ $statusTranslations[$booking->status] ?? $booking->status }}">

                    {{ ucfirst($booking->status) }}

                </span>

            </p>

            <p>

                <strong data-en="Visit Date:"
                        data-ar="تاريخ الزيارة:">

                    Visit Date:

                </strong>

                <span data-en="{{ $dateEn }}"
                      data-ar="{{ $dateAr }}">

                    {{ $dateEn }}

                </span>

            </p>

            <p>

                <strong data-en="Visit Time:"
                        data-ar="وقت الزيارة:">

                    Visit Time:

                </strong>

                <span dir="auto"
                      data-en="{{ $timeEn }}"
                      data-ar="{{ $timeAr }}">

                    {{ $timeEn }}

                </span>

            </p>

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


        {{-- QR Code --}}

        @if(in_array($booking->status, ['confirmed', 'waiting', 'inside'])
            && $booking->qr_code_token)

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
                   data-ar="اعرض رمز الدخول عند مدخل المتحف.">

                    Present this QR Code at the museum entrance.

                </p>

            </div>

        @endif


        {{-- Back to Home --}}

        <a href="{{ route('visitor.home') }}"
           class="booking-btn"
           data-en="Back to Home"
           data-ar="العودة إلى الصفحة الرئيسية">

            Back to Home

        </a>

    </div>

</div>

@endsection
