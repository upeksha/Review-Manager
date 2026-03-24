<?php

namespace App\Http\Controllers;

use App\Actions\Feedback\UpdateFeedbackWorkflowAction;
use App\Http\Requests\UpdateFeedbackWorkflowRequest;
use App\Models\FeedbackSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $business = $request->user()->business;
        $filter = $request->string('filter', 'open')->toString();
        $search = trim($request->string('search')->toString());
        $source = $request->string('source', 'all')->toString();

        $feedback = $business->feedbackSubmissions()
            ->with(['qrCode', 'campaignMessage.campaign', 'customer'])
            ->when($filter === 'open', fn ($query) => $query->whereIn('status', ['new', 'in_review', 'follow_up_needed']))
            ->when($filter === 'resolved', fn ($query) => $query->whereIn('status', ['resolved', 'closed']))
            ->when($filter !== 'all' && ! in_array($filter, ['open', 'resolved'], true), fn ($query) => $query->where('status', $filter))
            ->when($source === 'qr', fn ($query) => $query->whereNotNull('qr_code_id'))
            ->when($source === 'campaign', fn ($query) => $query->whereNotNull('campaign_message_id'))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%')
                        ->orWhere('message', 'like', '%'.$search.'%')
                        ->orWhere('internal_notes', 'like', '%'.$search.'%')
                        ->orWhereHas('customer', function ($query) use ($search): void {
                            $query->where('first_name', 'like', '%'.$search.'%')
                                ->orWhere('last_name', 'like', '%'.$search.'%')
                                ->orWhere('email', 'like', '%'.$search.'%')
                                ->orWhere('phone', 'like', '%'.$search.'%');
                        });
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('feedback.index', [
            'business' => $business,
            'feedback' => $feedback,
            'filter' => $filter,
            'search' => $search,
            'source' => $source,
            'statusOptions' => FeedbackSubmission::statuses(),
            'stats' => [
                'total' => $business->feedbackSubmissions()->count(),
                'open' => $business->feedbackSubmissions()->whereIn('status', ['new', 'in_review', 'follow_up_needed'])->count(),
                'resolved' => $business->feedbackSubmissions()->whereIn('status', ['resolved', 'closed'])->count(),
            ],
        ]);
    }

    public function show(Request $request, FeedbackSubmission $feedback): View
    {
        $this->authorizeOwnership($request, $feedback);

        return view('feedback.show', [
            'business' => $request->user()->business,
            'feedback' => $feedback->load(['qrCode', 'campaignMessage.campaign', 'customer']),
            'statusOptions' => FeedbackSubmission::statuses(),
            'followUpOptions' => FeedbackSubmission::followUpStatuses(),
        ]);
    }

    public function update(
        UpdateFeedbackWorkflowRequest $request,
        FeedbackSubmission $feedback,
        UpdateFeedbackWorkflowAction $action,
    ): RedirectResponse {
        $this->authorizeOwnership($request, $feedback);

        $action->handle($feedback, $request->validated());

        return redirect()
            ->route('feedback.show', $feedback)
            ->with('status', 'feedback-updated');
    }

    protected function authorizeOwnership(Request $request, FeedbackSubmission $feedback): void
    {
        abort_unless($feedback->business_id === $request->user()->business->id, 403);
    }
}
