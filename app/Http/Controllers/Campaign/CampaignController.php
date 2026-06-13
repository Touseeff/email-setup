<?php

namespace App\Http\Controllers\Campaign;

use App\Http\Controllers\Controller;
use App\Http\Requests\Campaign\StoreCampaignRequest;
use App\Http\Requests\Campaign\UpdateCampaignRequest;
use App\Models\Campaign;
use App\Models\EmailTemplate;
use App\Models\SendLog;
use App\Services\CampaignService;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::withCount('sendLogs')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        $templates = EmailTemplate::orderBy('name')->get();
        return view('campaigns.create', compact('templates'));
    }

    public function store(StoreCampaignRequest $request, CampaignService $campaignService)
    {
        $campaignService->createCampaign(
            $request->name,
            $request->template_sequence,
            array_map('intval', $request->delay_days)
        );

        return redirect()->route('campaigns.index')->with('success', 'Campaign created successfully.');
    }

    public function show(Campaign $campaign)
    {
        $totalContacts = \App\Models\Contact::active()->count();

        $stepStats = SendLog::where('campaign_id', $campaign->id)
            ->selectRaw('step, COUNT(*) as count, status')
            ->groupBy('step', 'status')
            ->get();

        $recentSends = SendLog::with('contact')
            ->where('campaign_id', $campaign->id)
            ->orderBy('sent_at', 'desc')
            ->limit(20)
            ->get();

        $templates = EmailTemplate::whereIn('name', $campaign->template_sequence)->get()->keyBy('name');

        return view('campaigns.show', compact('campaign', 'totalContacts', 'stepStats', 'recentSends', 'templates'));
    }

    public function edit(Campaign $campaign)
    {
        $templates = EmailTemplate::orderBy('name')->get();
        return view('campaigns.edit', compact('campaign', 'templates'));
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign)
    {
        $campaign->update([
            'name' => $request->name,
            'template_sequence' => $request->template_sequence,
            'delay_days' => array_map('intval', $request->delay_days),
        ]);

        return redirect()->route('campaigns.show', $campaign)->with('success', 'Campaign updated successfully.');
    }

    public function destroy(Campaign $campaign)
    {
        $campaign->delete();
        return redirect()->route('campaigns.index')->with('success', 'Campaign deleted.');
    }

    public function toggleStatus(Campaign $campaign)
    {
        $newStatus = $campaign->status === 'active' ? 'paused' : 'active';
        $campaign->update(['status' => $newStatus]);

        return response()->json(['status' => $newStatus]);
    }

    public function run(Campaign $campaign, CampaignService $campaignService)
    {
        $result = $campaignService->runCampaign($campaign->id);
        return response()->json($result);
    }
}
