<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');

        $reviews = Review::with(['user', 'booking', 'admin'])
            ->where('approval_status', $status)
            ->latest()
            ->paginate(in_array(request()->integer("per_page", 5), [5, 10, 25, 50], true) ? request()->integer("per_page", 5) : 5)
            ->withQueryString();

        $pendingCount = Review::where('approval_status', 'pending')->count();

        $approvedCount = Review::where('approval_status', 'approved')->count();

        $rejectedCount = Review::where('approval_status', 'rejected')->count();

        return view('admin.reviews.index', compact(
            'reviews',
            'status',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }


    // Approve Review

    public function approve($id, NotificationService $notificationService)
    {
        DB::transaction(function () use ($id, $notificationService) {

            $review = Review::lockForUpdate()->findOrFail($id);

            if ($review->approval_status === 'approved') {
                return;
            }

            $review->approval_status = 'approved';
            $review->admin_id = auth()->id();
            $review->save();

            // Send Notification

            $notificationService->send(
                $review->user_id,
                'Review Approved',
                'Your museum review has been approved.',
                'review',
                $review->booking_id
            );

        });

        return back()->with('success', 'Review approved successfully.');
    }


    // Reject Review

    public function reject($id, NotificationService $notificationService)
    {
        DB::transaction(function () use ($id, $notificationService) {

            $review = Review::lockForUpdate()->findOrFail($id);

            if ($review->approval_status === 'rejected') {
                return;
            }

            $review->approval_status = 'rejected';
            $review->admin_id = auth()->id();
            $review->save();

            // Send Notification

            $notificationService->send(
                $review->user_id,
                'Review Rejected',
                'Your museum review has been rejected.',
                'review',
                $review->booking_id
            );

        });

        return back()->with('success', 'Review rejected successfully.');
    }

    public function show($id)
    {
        $review = Review::with(['user', 'booking', 'admin'])
            ->findOrFail($id);

        return view('admin.reviews.show', compact('review'));
    }
}