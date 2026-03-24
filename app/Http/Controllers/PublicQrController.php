<?php

namespace App\Http\Controllers;

use App\Actions\PublicQr\RecordQrScanAction;
use App\Actions\PublicQr\SubmitPrivateFeedbackAction;
use App\Actions\PublicQr\SubmitQrRatingAction;
use App\Http\Requests\SubmitPrivateFeedbackRequest;
use App\Http\Requests\SubmitQrRatingRequest;
use App\Models\QrCode;
use App\Models\RatingEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicQrController extends Controller
{
    public function show(Request $request, string $token, RecordQrScanAction $recordScan): View|Response
    {
        $qrCode = $this->findPublicQrCode($token);

        if (! $qrCode) {
            return response()->view('public.qr.invalid', [], 404);
        }

        $recordScan->handle($qrCode, $request->userAgent(), $request->ip());

        return view('public.qr.show', [
            'qrCode' => $qrCode,
            'business' => $qrCode->business,
            'ratingAction' => route('public.qr.rating', $qrCode->token),
        ]);
    }

    public function submitRating(SubmitQrRatingRequest $request, string $token, SubmitQrRatingAction $action): RedirectResponse|View|Response
    {
        $qrCode = $this->findPublicQrCode($token);

        if (! $qrCode) {
            return response()->view('public.qr.invalid', [], 404);
        }

        $ratingEvent = $action->handle($qrCode->business, (int) $request->integer('rating'), 'qr', $qrCode);

        if ($ratingEvent->rating >= 4) {
            if (filled($qrCode->business->google_review_url)) {
                return redirect()->away($qrCode->business->google_review_url);
            }

            return view('public.qr.missing-google-url', [
                'business' => $qrCode->business,
                'qrCode' => $qrCode,
            ]);
        }

        return redirect()->route('public.qr.feedback.create', [
            'token' => $qrCode->token,
            'ratingEvent' => $ratingEvent->id,
        ]);
    }

    public function feedbackForm(string $token, RatingEvent $ratingEvent): View|Response
    {
        $qrCode = $this->findPublicQrCode($token);

        if (! $qrCode || $ratingEvent->qr_code_id !== $qrCode->id || $ratingEvent->rating >= 4) {
            return response()->view('public.qr.invalid', [], 404);
        }

        return view('public.qr.feedback', [
            'business' => $qrCode->business,
            'qrCode' => $qrCode,
            'ratingEvent' => $ratingEvent,
            'feedbackAction' => route('public.qr.feedback.store', ['token' => $qrCode->token, 'ratingEvent' => $ratingEvent->id]),
        ]);
    }

    public function submitFeedback(
        SubmitPrivateFeedbackRequest $request,
        string $token,
        RatingEvent $ratingEvent,
        SubmitPrivateFeedbackAction $action,
    ): RedirectResponse|Response {
        $qrCode = $this->findPublicQrCode($token);

        if (! $qrCode || $ratingEvent->qr_code_id !== $qrCode->id || $ratingEvent->rating >= 4) {
            return response()->view('public.qr.invalid', [], 404);
        }

        $action->handle($qrCode->business, $ratingEvent, [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'message' => $request->string('message')->toString(),
        ], $qrCode);

        return redirect()->route('public.qr.thank-you', $qrCode->token);
    }

    public function thankYou(string $token): View|Response
    {
        $qrCode = $this->findPublicQrCode($token);

        if (! $qrCode) {
            return response()->view('public.qr.invalid', [], 404);
        }

        return view('public.qr.thank-you', [
            'business' => $qrCode->business,
            'qrCode' => $qrCode,
        ]);
    }

    protected function findPublicQrCode(string $token): ?QrCode
    {
        return QrCode::query()
            ->with('business.user')
            ->where('token', $token)
            ->where('is_active', true)
            ->first();
    }
}
