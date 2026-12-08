<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\AiGeneration;
use App\Services\CampaignAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    // Display campaigns
    public function index()
    {
        $campaigns = Campaign::latest()->paginate(in_array(request()->integer("per_page", 5), [5, 10, 25, 50], true) ? request()->integer("per_page", 5) : 5)->withQueryString();

        $totalCampaigns = Campaign::count();

        $activeCampaigns = Campaign::where('status', 'active')->count();

        $draftCampaigns = Campaign::where('status', 'draft')->count();

        return view('admin.campaigns.index', compact(
            'campaigns',
            'totalCampaigns',
            'activeCampaigns',
            'draftCampaigns'
        ));
    }

    // Create campaign
    public function store(Request $request)
    {
        $validated = $this->validateCampaign($request);

        $validated['user_id'] = Auth::id();

        $validated['tracking_code'] = (string) Str::uuid();

        $validated['status'] = 'draft';

        $campaign = Campaign::create($validated);

        return redirect()
            ->route('admin.campaigns.show', $campaign->id)
            ->with('success', 'Campaign created successfully.');
    }

    // Show campaign details
    public function show($id)
    {
        $campaign = Campaign::findOrFail($id);

        $generations = $campaign->aiGenerations()
            ->latest()
            ->paginate(in_array(request()->integer("per_page", 5), [5, 10, 25, 50], true) ? request()->integer("per_page", 5) : 5)->withQueryString();

        return view('admin.campaigns.show', compact(
            'campaign',
            'generations'
        ));
    }

    // Update campaign
    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $validated = $this->validateCampaign($request);

        $campaign->update($validated);

        return back()->with(
            'success',
            'Campaign updated successfully.'
        );
    }

    // Delete campaign
    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);

        $campaign->delete();

        return redirect()
            ->route('admin.campaigns.index')
            ->with('success', 'Campaign deleted successfully.');
    }

    // Generate caption
    public function generateCaption(
        CampaignAIService $service,
        $id
    ) {
        return $this->generate($service, $id, 'caption');
    }

    // Generate poster
    public function generatePoster(
        CampaignAIService $service,
        $id
    ) {
        return $this->generate($service, $id, 'poster');
    }

    // Generate campaign plan
    public function generatePlan(
        CampaignAIService $service,
        $id
    ) {
        return $this->generate($service, $id, 'plan');
    }

    // Handle AI generation
    private function generate(
        CampaignAIService $service,
        $id,
        string $type
    ) {
        $campaign = Campaign::findOrFail($id);

        try {

            $result = $service->generate($campaign, $type);

            AiGeneration::create([
                'campaign_id' => $campaign->id,

                'prompt' => $result['prompt'],

                'generated_text' => json_encode([
                    'type' => $type,
                    'model' => $result['model'],
                    'content' => $result['content'],
                ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ]);

            return back()->with(
                'success',
                'AI content generated successfully.'
            );

        } catch (\Exception $e) {

            report($e);

            return back()->with(
                'error',
                'AI generation failed. Please try again.'
            );
        }
    }

    // Approve generated content
    public function approveGeneration($id, $generationId)
    {
        $campaign = Campaign::findOrFail($id);

        $generation = $campaign->aiGenerations()
            ->findOrFail($generationId);

        $data = json_decode(
            $generation->generated_text,
            true
        );

        if (
            !is_array($data) ||
            !isset($data['type'], $data['content']) ||
            !in_array($data['type'], ['poster', 'caption', 'plan'], true)
        ) {
            return back()->with(
                'error',
                'Invalid generated content.'
            );
        }

        if ($data['type'] === 'poster') {

            $campaign->update([
                'poster_image' => $data['content'],
            ]);

        } else {

            $content = $campaign->ai_content ?? [];

            $content[$data['type']] = $data['content'];

            $campaign->update([
                'ai_content' => $content,
            ]);
        }

        return back()->with(
            'success',
            'AI content approved successfully.'
        );
    }

    // Change campaign status
 
    public function changeStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:draft,active,completed,archived',
    ]);

    $campaign = Campaign::findOrFail($id);

    if ($request->status === 'active') {
        return $this->publish($id);
    }

    $campaign->update([
        'status' => $request->status,
    ]);

    return back()->with(
        'success',
        'Campaign status updated successfully.'
    );
}

    // Campaign validation
    private function validateCampaign(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',

            'campaign_goal' => 'required|string|max:255',

            'target_audience' => 'nullable|string|max:255',

            'description' => 'nullable|string',

            'content_language' => 'required|in:ar,en,both',

            'content_style' => 'nullable|string|max:255',

            'start_date' => 'nullable|date',

            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);
    }

    public function publish($id)
{
    $campaign = Campaign::findOrFail($id);

    if (
        empty($campaign->poster_image) ||
        empty($campaign->ai_content['caption'])
    ) {
        return back()->with(
            'error',
            'Please approve the poster and caption before publishing.'
        );
    }

    $campaign->update([
        'status' => 'active',
    ]);

    return back()->with(
        'success',
        'Campaign published successfully.'
    );
}

public function unpublish($id)
{
    $campaign = Campaign::findOrFail($id);

    $campaign->update([
        'status' => 'draft',
    ]);

    return back()->with(
        'success',
        'Campaign unpublished successfully.'
    );
}
}