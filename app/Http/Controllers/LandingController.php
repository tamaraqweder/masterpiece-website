<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Review;
use App\Models\TicketType;

class LandingController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::where('status', 'active')
            ->whereNotNull('poster_image')
            ->whereNotNull('ai_content->caption')
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', today());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', today());
            })
            ->latest()
            ->get();

        $ticketTypes = TicketType::where('is_active', true)
            ->orderBy('price')
            ->get(['id', 'name', 'description', 'price']);

        // Approved visitor reviews for the home page (read-only, first name only)
        $reviews = Review::with('user:id,name')
            ->where('approval_status', 'approved')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn ($r) => [
                'rating' => (int) $r->rating,
                'comment' => (string) str($r->review_comment ?? '')->limit(240),
                'name' => (string) str($r->user->name ?? '')->trim()->explode(' ')->first(),
            ])
            ->values();

        return view('landing', compact(
            'campaigns',
            'ticketTypes',
            'reviews'
        ));
    }
}