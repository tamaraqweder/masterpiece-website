<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MyReviewController extends Controller
{
    public function index()
    {
        // My Reviews

        $reviews = Review::where('user_id', Auth::id())
            ->with('booking')
            ->latest()
            ->paginate(5);

        // Bookings Available for Review

        $availableBookings = Booking::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->whereDoesntHave('review', function ($query) {
                $query->withTrashed();
            })
            ->with('timeSlot')
            ->latest()
            ->get();

        // Statistics

        $totalReviews = Review::where('user_id', Auth::id())
            ->count();

        $pendingReviews = Review::where('user_id', Auth::id())
            ->where('approval_status', 'pending')
            ->count();

        $approvedReviews = Review::where('user_id', Auth::id())
            ->where('approval_status', 'approved')
            ->count();

        $rejectedReviews = Review::where('user_id', Auth::id())
            ->where('approval_status', 'rejected')
            ->count();

        return view('visitor.reviews.index', compact(
            'reviews',
            'availableBookings',
            'totalReviews',
            'pendingReviews',
            'approvedReviews',
            'rejectedReviews'
        ));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|integer',
            'rating' => 'required|integer|min:1|max:5',
            'review_comment' => 'nullable|string|max:2000',
        ]);

        $created = DB::transaction(function () use ($validated) {

            $booking = Booking::where('id', $validated['booking_id'])
                ->where('user_id', Auth::id())
                ->where('status', 'completed')
                ->lockForUpdate()
                ->firstOrFail();

            $existingReview = Review::withTrashed()
                ->where('booking_id', $booking->id)
                ->exists();

            if ($existingReview) {
                return false;
            }

            Review::create([
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
                'rating' => $validated['rating'],
                'review_comment' => $validated['review_comment'] ?? null,
                'approval_status' => 'pending',
                'admin_id' => null,
                'review_date' => now(),
            ]);

            return true;
        });

        if (!$created) {

            return back()->with(
                'error',
                'You have already reviewed this booking.'
            );
        }

        return redirect()
            ->route('visitor.reviews.index')
            ->with(
                'success',
                'Review submitted successfully. Waiting for admin approval.'
            );
    }
}