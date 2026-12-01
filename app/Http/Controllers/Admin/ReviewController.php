<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');

        $reviews = Review::with(['user', 'booking', 'admin'])
            ->where('approval_status', $status)
            ->latest()
            ->paginate(5)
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

    public function approve($id)
    {
        $review = Review::findOrFail($id);

        $review->approval_status = 'approved';
        $review->admin_id = auth()->id();
        $review->save();

        return back()->with('success', 'Review approved successfully.');
    }

    public function reject($id)
    {
        $review = Review::findOrFail($id);

        $review->approval_status = 'rejected';
        $review->admin_id = auth()->id();
        $review->save();

        return back()->with('success', 'Review rejected successfully.');
    }
}