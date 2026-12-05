@extends('layouts.visitor')

@section('title', 'My Reviews')

@section('content')

<div class="booking-container">

    <h1>My Reviews</h1>

    <p>Share your museum experience with us.</p>


    {{-- Messages --}}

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

    <div class="tickets-grid">

        <div class="booking-card">
            <h3>Total Reviews</h3>
            <h2>{{ $totalReviews }}</h2>
        </div>

        <div class="booking-card">
            <h3>Pending</h3>
            <h2>{{ $pendingReviews }}</h2>
        </div>

        <div class="booking-card">
            <h3>Approved</h3>
            <h2>{{ $approvedReviews }}</h2>
        </div>

        <div class="booking-card">
            <h3>Rejected</h3>
            <h2>{{ $rejectedReviews }}</h2>
        </div>

    </div>


    {{-- Add Review --}}

    <div class="booking-card">

        <h2>Write a Review</h2>

        @if($availableBookings->isNotEmpty())

            <form action="{{ route('visitor.reviews.store') }}"
                  method="POST">

                @csrf

                <label>Select Booking</label>

                <select name="booking_id" required>

                    <option value="">Select your visit</option>

                    @foreach($availableBookings as $booking)

                        <option value="{{ $booking->id }}"
                            @selected(old('booking_id') == $booking->id)>

                            {{ $booking->booking_number }}

                            -

                            {{ $booking->timeSlot?->start_at }}

                        </option>

                    @endforeach

                </select>


                <label>Rating</label>

                <select name="rating" required>

                    <option value="">Select Rating</option>

                    @for($i = 5; $i >= 1; $i--)

                        <option value="{{ $i }}"
                            @selected(old('rating') == $i)>

                            {{ $i }} / 5

                        </option>

                    @endfor

                </select>


                <label>Comment</label>

                <textarea
                    name="review_comment"
                    rows="5"
                    maxlength="2000"
                    placeholder="Tell us about your experience..."
                >{{ old('review_comment') }}</textarea>


                <button type="submit" class="btn primary">

                    Submit Review

                </button>

            </form>

        @else

            <p>No completed bookings available for review.</p>

            <a href="{{ route('visitor.my-bookings.index') }}"
               class="btn primary">

                My Bookings

            </a>

        @endif

    </div>


    {{-- My Reviews --}}

    <h2>Review History</h2>

    <div class="tickets-grid">

        @forelse($reviews as $review)

            <div class="booking-card">

                <h3>
                    {{ $review->booking?->booking_number ?? 'Booking' }}
                </h3>

                <p style="color: #eab308; font-size: 22px;">

                    {{ str_repeat('★', (int) $review->rating) }}
                    {{ str_repeat('☆', 5 - (int) $review->rating) }}

                </p>

                <p>Rating: {{ $review->rating }} / 5</p>

                <p>{{ $review->review_comment }}</p>

                <p>
                    Date:
                    {{ $review->review_date?->format('d M Y') }}
                </p>

                @if($review->approval_status === 'pending')

                    <strong style="color: #d97706;">
                        Pending Approval
                    </strong>

                @elseif($review->approval_status === 'approved')

                    <strong style="color: green;">
                        Approved
                    </strong>

                @elseif($review->approval_status === 'rejected')

                    <strong style="color: red;">
                        Rejected
                    </strong>

                @endif

            </div>

        @empty

            <p>You have not submitted any reviews yet.</p>

        @endforelse

    </div>

    {{ $reviews->links() }}

</div>

@endsection