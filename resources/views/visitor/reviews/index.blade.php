@extends('layouts.visitor')

@section('title', 'My Reviews')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
@endpush

@section('content')

<div class="vk-page vk-reviews">

    @include('visitor.partials.hero', [
        'tone' => 'coral',
        'art' => 'chat',
        'photo' => 'exhibits/art-studio.jpg',
        'script' => ['Tell us your story', 'احكيلنا تجربتك'],
        'title' => ['My Reviews', 'تقييماتي'],
        'lead' => ['Share your museum experience with us.', 'شاركنا تجربتك في المتحف.'],
        'stats' => [
            ['Total Reviews', 'إجمالي التقييمات', $totalReviews],
            ['Pending', 'قيد المراجعة', $pendingReviews],
            ['Approved', 'المقبولة', $approvedReviews],
            ['Rejected', 'المرفوضة', $rejectedReviews],
        ],
    ])

    @if(session('success'))
        <div data-cmj-popup="success" hidden>
            {{ session('success') }}
        </div>
    @endif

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

    <div class="vk-body vk-reviews-layout">

        {{-- Add Review: a postcard --}}
        <section class="vk-postcard">

            <div class="vk-postcard-head">
                <h2 data-en="Write a Review" data-ar="إضافة تقييم">Write a Review</h2>
                <span class="vk-postmark" aria-hidden="true">CMJ</span>
            </div>

            @if($availableBookings->isNotEmpty())

                <form action="{{ route('visitor.reviews.store') }}"
                      method="POST"
                      class="vk-form">
                    @csrf

                    <label class="vk-field" for="booking_id">
                        <span data-en="Select Booking" data-ar="اختر الحجز">Select Booking</span>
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
                    </label>

                    <fieldset class="vk-field vk-rate">
                        <legend data-en="Rating" data-ar="التقييم">Rating</legend>
                        <div class="vk-stars-input" dir="ltr">
                            @for($i = 5; $i >= 1; $i--)
                                <input type="radio"
                                       name="rating"
                                       id="rating-{{ $i }}"
                                       value="{{ $i }}"
                                       @checked(old('rating') == $i)
                                       @if($i === 5) required @endif>
                                <label for="rating-{{ $i }}" title="{{ $i }} / 5">
                                    <span class="vk-sr">{{ $i }} / 5</span>
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.8l2.8 5.9 6.4.8-4.7 4.4 1.2 6.4L12 17.1l-5.7 3.2 1.2-6.4-4.7-4.4 6.4-.8z"/></svg>
                                </label>
                            @endfor
                        </div>
                    </fieldset>

                    <label class="vk-field" for="review_comment">
                        <span data-en="Comment" data-ar="التعليق">Comment</span>
                        <textarea name="review_comment"
                                  id="review_comment"
                                  rows="5"
                                  maxlength="2000">{{ old('review_comment') }}</textarea>
                    </label>

                    <button type="submit"
                            class="vk-btn vk-btn--ink"
                            data-en="Submit Review"
                            data-ar="إرسال التقييم">
                        Submit Review
                    </button>
                </form>

            @else

                <div class="vk-postcard-empty">
                    <p data-en="No completed bookings available for review."
                       data-ar="لا توجد حجوزات مكتملة متاحة للتقييم.">
                        No completed bookings available for review.
                    </p>
                    <a href="{{ route('visitor.my-bookings.index') }}"
                       class="vk-btn vk-btn--ink"
                       data-en="My Bookings"
                       data-ar="حجوزاتي">
                        My Bookings
                    </a>
                </div>

            @endif

        </section>

        {{-- Review History --}}
        <section class="vk-wall">

            <div class="vk-section-head">
                <h2 data-en="Review History" data-ar="سجل التقييمات">Review History</h2>
            </div>

            <div class="vk-notes">

                @forelse($reviews as $review)

                    <article class="vk-quote" data-status="{{ $review->approval_status }}">

                        <div class="vk-quote-top">
                            <div class="vk-quote-stars" dir="ltr" aria-label="{{ $review->rating }} / 5">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="{{ $i <= $review->rating ? 'on' : '' }}" aria-hidden="true">★</span>
                                @endfor
                            </div>

                            @if($review->approval_status === 'pending')
                                <span class="vk-status" data-status="pending">
                                    <i aria-hidden="true"></i>
                                    <span data-en="Pending Approval" data-ar="قيد المراجعة">Pending Approval</span>
                                </span>
                            @elseif($review->approval_status === 'approved')
                                <span class="vk-status" data-status="approved">
                                    <i aria-hidden="true"></i>
                                    <span data-en="Approved" data-ar="مقبول">Approved</span>
                                </span>
                            @elseif($review->approval_status === 'rejected')
                                <span class="vk-status" data-status="rejected">
                                    <i aria-hidden="true"></i>
                                    <span data-en="Rejected" data-ar="مرفوض">Rejected</span>
                                </span>
                            @endif
                        </div>

                        <blockquote dir="auto">{{ $review->review_comment }}</blockquote>

                        <footer>
                            <span dir="ltr">{{ $review->booking?->booking_number ?? 'Booking' }}</span>
                            <span>
                                <span data-en="Rating:" data-ar="التقييم:">Rating:</span>
                                {{ $review->rating }} / 5
                            </span>
                            <span>
                                <span data-en="Date:" data-ar="التاريخ:">Date:</span>
                                {{ $review->review_date?->format('d M Y') }}
                            </span>
                        </footer>

                    </article>

                @empty

                    <p class="vk-shelf-empty"
                       data-en="You have not submitted any reviews yet."
                       data-ar="لم تقم بإضافة أي تقييمات بعد.">
                        You have not submitted any reviews yet.
                    </p>

                @endforelse

            </div>

            <div class="vk-pager">
                {{ $reviews->links('components.pagination.visitor') }}
            </div>

        </section>

    </div>

</div>

@endsection
