<?php

namespace App\Http\Controllers;

use App\Actions\Campaigns\CreateCampaignAction;
use App\Actions\Campaigns\DeleteDraftCampaignAction;
use App\Actions\Campaigns\SendCampaignAction;
use App\Actions\Campaigns\UpdateCampaignAction;
use App\Http\Requests\StoreCampaignRequest;
use App\Http\Requests\UpdateCampaignRequest;
use App\Models\Campaign;
use App\Support\Campaigns\CampaignAnalyticsService;
use App\Support\Campaigns\CampaignRecipientResolver;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(Request $request): View
    {
        $business = $request->user()->business;

        return view('campaigns.index', [
            'business' => $business,
            'campaigns' => $business->campaigns()
                ->withCount('messages')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(Request $request): View
    {
        $business = $request->user()->business;
        $type = $this->campaignType($request);

        return view('campaigns.create', [
            'business' => $business,
            'campaign' => null,
            'campaignType' => $type,
            'activeCustomers' => $business->customers()
                ->whereNull('opted_out_at')
                ->whereNotNull('email')
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(),
            'defaultSubject' => config("campaigns.{$type}.default_subject"),
            'defaultBody' => config("campaigns.{$type}.default_body"),
        ]);
    }

    public function store(StoreCampaignRequest $request, CreateCampaignAction $action): RedirectResponse
    {
        $campaign = $action->handle($request->user()->business, $request->validated());

        return redirect()->route('campaigns.show', $campaign)->with('status', 'campaign-created');
    }

    public function show(
        Request $request,
        Campaign $campaign,
        CampaignRecipientResolver $resolver,
        CampaignAnalyticsService $analytics,
    ): View {
        $this->authorizeOwnership($request, $campaign);

        return view('campaigns.show', [
            'business' => $request->user()->business,
            'campaign' => $campaign->load(['messages.customer']),
            'recipientPreview' => $campaign->status === 'draft' ? $resolver->resolve($campaign) : null,
            'stats' => $analytics->forCampaign($campaign),
        ]);
    }

    public function edit(Request $request, Campaign $campaign): View
    {
        $this->authorizeOwnership($request, $campaign);
        abort_unless($campaign->status === 'draft', 404);

        $business = $request->user()->business;

        return view('campaigns.edit', [
            'business' => $business,
            'campaign' => $campaign,
            'campaignType' => $campaign->type,
            'activeCustomers' => $business->customers()
                ->whereNull('opted_out_at')
                ->whereNotNull('email')
                ->orderBy('first_name')
                ->orderBy('last_name')
                ->get(),
            'defaultSubject' => config("campaigns.{$campaign->type}.default_subject"),
            'defaultBody' => config("campaigns.{$campaign->type}.default_body"),
        ]);
    }

    public function update(UpdateCampaignRequest $request, Campaign $campaign, UpdateCampaignAction $action): RedirectResponse
    {
        $this->authorizeOwnership($request, $campaign);
        $action->handle($campaign, $request->validated());

        return redirect()->route('campaigns.show', $campaign)->with('status', 'campaign-updated');
    }

    public function send(Request $request, Campaign $campaign, SendCampaignAction $action): RedirectResponse
    {
        $this->authorizeOwnership($request, $campaign);
        $action->handle($campaign);

        return redirect()->route('campaigns.show', $campaign)->with('status', 'campaign-sent');
    }

    public function destroy(Request $request, Campaign $campaign, DeleteDraftCampaignAction $action): RedirectResponse
    {
        $this->authorizeOwnership($request, $campaign);
        $action->handle($campaign);

        return redirect()->route('dashboard.campaigns')->with('status', 'campaign-deleted');
    }

    protected function authorizeOwnership(Request $request, Campaign $campaign): void
    {
        abort_unless($campaign->business_id === $request->user()->business->id, 403);
    }

    protected function campaignType(Request $request): string
    {
        return in_array($request->query('type'), ['review_request', 'win_back'], true)
            ? $request->query('type')
            : 'review_request';
    }
}
