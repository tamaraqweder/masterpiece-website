<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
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

        return view('landing', compact(
            'campaigns',
            'ticketTypes'
        ));
    }
}