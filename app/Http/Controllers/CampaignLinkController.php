<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignLinkController extends Controller
{
    public function show(Request $request, $code)
    {
        $source = $request->query('source');

        abort_unless(
            in_array($source, ['facebook', 'instagram']),
            404
        );

        $campaign = Campaign::where('tracking_code', $code)
            ->where('status', 'active')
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
            ->firstOrFail();

        $campaign->increment('visit_count');

        return view('campaign-public', compact(
            'campaign',
            'source'
        ));
    }
}