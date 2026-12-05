@extends('layouts.visitor')

@section('title', 'My Reviews')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/reviews.css') }}">
@endpush

@section('content')

<div class="booking-container visitor-page reviews-page">

    <h1 data-en="My Reviews" data-ar="تقييماتي">
        My Reviews
    </h1>

    <p data-en="Share your museum experience with us."
       data-ar="شاركنا تجربتك في المتحف.">
        Share your museum experience with us.
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Statistics --}}

    <div class="tickets-grid metric-grid">

        <div class="booking-card">

            <h3 data-en="Total Reviews" data-ar="إجمالي التقييمات">
                Total Reviews
            </h3>

            <h2>{{ $totalReviews }}</h2>

        </div>

        <div class="booking-card">

            <h3 data-en="Pending" data-ar="قيد المراجعة">
                Pending
            </h3>

            <h2>{{ $pendingReviews }}</h2>

        </div>

        <div class="booking-card">

            <h3 data-en="Approved" data-ar="المقبولة">
                Approved
            </h3>

            <h2>{{ $approvedReviews }}</h2>

        </div>

        <div class="booking-card">

            <h3 data-en="Rejected" data-ar="المرفوضة">
                Rejected
            </h3>

            <h2>{{ $rejectedReviews }}</h2>

        </div>

    </div>

    {{-- Add Review --}}

    <div class="booking-card">

        <h2 data-en="Write a Review" data-ar="إضافة تقييم">
            Write a Review
        </h2>

        @if($availableBookings->isNotEmpty())

            <form action="{{ route('visitor.reviews.store') }}"
                  method="POST">

                @csrf

                <label for="booking_id"
                       data-en="Select Booking"
                       data-ar="اختر الحجز">
                    Select Booking
                </label>

                <select name="booking_id" id="booking_id" required>

                    <option value=""
                            data-en="Select your visit"
                            data-ar="اختر زيارتك">
                        Select your visit
                    </option>

                    @foreach($availableBookings as $booking)

                        <option value="{{ $booking->id }}"
                                @selected(old('booking_id') == $booking->id)>

                            {{ $booking->booking_number }}
                            -
                            {{ $booking->timeSlot?->start_at }}

                        </option>

                    @endforeach

                </select>

                <label for="rating"
                       data-en="Rating"
                       data-ar="التقييم">
                    Rating
                </label>

                <select name="rating" id="rating" required>

                    <option value=""
                            data-en="Select Rating"
                            data-ar="اختر التقييم">
                        Select Rating
                    </option>

                    @for($i = 5; $i >= 1; $i--)

                        <option value="{{ $i }}"
                                @selected(old('rating') == $i)>

                            {{ $i }} / 5

                        </option>

                    @endfor

                </select>

                <label for="review_comment"
                       data-en="Comment"
                       data-ar="التعليق">
                    Comment
                </label>

                <textarea name="review_comment"
                          id="review_comment"
                          rows="5"
                          maxlength="2000">{{ old('review_comment') }}</textarea>

                <button type="submit"
                        class="btn primary"
                        data-en="Submit Review"
                        data-ar="إرسال التقييم">

                    Submit Review

                </button>

            </form>

        @else

            <p data-en="No completed bookings available for review."
               data-ar="لا توجد حجوزات مكتملة متاحة للتقييم.">

                No completed bookings available for review.

            </p>

            <a href="{{ route('visitor.my-bookings.index') }}"
               class="btn primary"
               data-en="My Bookings"
               data-ar="حجوزاتي">

                My Bookings

            </a>

        @endif

    </div>

    {{-- Review History --}}

    <h2 data-en="Review History" data-ar="سجل التقييمات">
        Review History
    </h2>

    <div class="tickets-grid">

        @forelse($reviews as $review)

            <div class="booking-card">

                <h3 dir="ltr">

                    {{ $review->booking?->booking_number ?? 'Booking' }}

                </h3>

                {{-- Rating Stars --}}

                <div class="review-stars" dir="ltr">

                    @for($i = 1; $i <= 5; $i++)

                        @if($i <= $review->rating)

                            <span>&#9733;</span>

                        @else

                            <span>&#9734;</span>

                        @endif

                    @endfor

                </div>

                <p>

                    <span data-en="Rating:" data-ar="التقييم:">
                        Rating:
                    </span>

                    {{ $review->rating }} / 5

                </p>

                <p>{{ $review->review_comment }}</p>

                <p>

                    <span data-en="Date:" data-ar="التاريخ:">
                        Date:
                    </span>

                    {{ $review->review_date?->format('d M Y') }}

                </p>

                @if($review->approval_status === 'pending')

                    <span class="review-status pending"
                          data-en="Pending Approval"
                          data-ar="قيد المراجعة">

                        Pending Approval

                    </span>

                @elseif($review->approval_status === 'approved')

                    <span class="review-status approved"
                          data-en="Approved"
                          data-ar="مقبول">

                        Approved

                    </span>

                @elseif($review->approval_status === 'rejected')

                    <span class="review-status rejected"
                          data-en="Rejected"
                          data-ar="مرفوض">

                        Rejected

                    </span>

                @endif

            </div>

        @empty

            <p data-en="You have not submitted any reviews yet."
               data-ar="لم تقم بإضافة أي تقييمات بعد.">

                You have not submitted any reviews yet.

            </p>

        @endforelse

    </div>

    <div class="pagination-container">

        {{ $reviews->links('components.pagination.visitor') }}

    </div>

</div>

@endsection