<?php

namespace App\Http\Controllers;

use App\Actions\PublicQr\SubmitPrivateFeedbackAction;
use App\Actions\PublicQr\SubmitQrRatingAction;
use App\Actions\PublicReviews\MarkCampaignMessageClickedAction;
use App\Http\Requests\SubmitPrivateFeedbackRequest;
use App\Http\Requests\SubmitQrRatingRequest;
use App\Models\CampaignMessage;
use App\Models\RatingEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicReviewController extends Controller
{
    public function show(string $token, MarkCampaignMessageClickedAction $markClicked): View|Response
    {
        $message = $this->findMessage($token);

        if (! $message) {
            return response()->view('public.qr.invalid', [
                'title' => 'This review link is unavailable',
                'message' => 'The link may be expired, invalid, or no longer active.',
            ], 404);
        }

        $markClicked->handle($message);

        return view('public.qr.show', [
            'business' => $message->business,
            'qrCode' => null,
            'ratingAction' => route('public.review.rating', $message->token),
        ]);
    }

    public function submitRating(SubmitQrRatingRequest $request, string $token, SubmitQrRatingAction $action): RedirectResponse|View|Response
    {
        $message = $this->findMessage($token);

        if (! $message) {
            return response()->view('public.qr.invalid', [
                'title' => 'This review link is unavailable',
                'message' => 'The link may be expired, invalid, or no longer active.',
            ], 404);
        }

        $ratingEvent = $action->handle($message->business, (int) $request->integer('rating'), 'email', null, $message);

        if ($ratingEvent->rating >= 4) {
            if (filled($message->business->google_review_url)) {
                return redirect()->away($message->business->google_review_url);
            }

            return view('public.qr.missing-google-url', [
                'business' => $message->business,
                'qrCode' => null,
            ]);
        }

        return redirect()->route('public.review.feedback.create', [
            'token' => $message->token,
            'ratingEvent' => $ratingEvent->id,
        ]);
    }

    public function feedbackForm(string $token, RatingEvent $ratingEvent): View|Response
    {
        $message = $this->findMessage($token);

        if (! $message || $ratingEvent->campaign_message_id !== $message->id || $ratingEvent->rating >= 4) {
            return response()->view('public.qr.invalid', [
                'title' => 'This review link is unavailable',
                'message' => 'The link may be expired, invalid, or no longer active.',
            ], 404);
        }

        return view('public.qr.feedback', [
            'business' => $message->business,
            'qrCode' => null,
            'ratingEvent' => $ratingEvent,
            'feedbackAction' => route('public.review.feedback.store', ['token' => $message->token, 'ratingEvent' => $ratingEvent->id]),
        ]);
    }

    public function submitFeedback(
        SubmitPrivateFeedbackRequest $request,
        string $token,
        RatingEvent $ratingEvent,
        SubmitPrivateFeedbackAction $action,
    ): RedirectResponse|Response {
        $message = $this->findMessage($token);

        if (! $message || $ratingEvent->campaign_message_id !== $message->id || $ratingEvent->rating >= 4) {
            return response()->view('public.qr.invalid', [
                'title' => 'This review link is unavailable',
                'message' => 'The link may be expired, invalid, or no longer active.',
            ], 404);
        }

        $action->handle($message->business, $ratingEvent, [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'message' => $request->string('message')->toString(),
        ], null, $message);

        return redirect()->route('public.review.thank-you', $message->token);
    }

    public function thankYou(string $token): View|Response
    {
        $message = $this->findMessage($token);

        if (! $message) {
            return response()->view('public.qr.invalid', [
                'title' => 'This review link is unavailable',
                'message' => 'The link may be expired, invalid, or no longer active.',
            ], 404);
        }

        return view('public.qr.thank-you', [
            'business' => $message->business,
            'qrCode' => null,
        ]);
    }

    protected function findMessage(string $token): ?CampaignMessage
    {
        return CampaignMessage::query()
            ->with(['business.user', 'customer', 'campaign'])
            ->where('token', $token)
            ->whereHas('campaign', fn ($query) => $query->whereIn('status', ['sent', 'completed']))
            ->first();
    }
}
