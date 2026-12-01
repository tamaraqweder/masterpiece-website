<?php

namespace App\Http\Controllers;

use App\Models\Campaign;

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

        return view('landing', compact('campaigns'));
    }
}