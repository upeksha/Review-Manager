<?php

namespace App\Http\Controllers;

use App\Actions\ActivityLogs\LogActivityAction;
use App\Http\Requests\StoreBusinessOnboardingRequest;
use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (request()->user()->hasCompletedOnboarding()) {
            return redirect()->route('dashboard');
        }

        return view('onboarding.show');
    }

    public function store(StoreBusinessOnboardingRequest $request, LogActivityAction $log): RedirectResponse
    {
        $user = $request->user();

        $business = Business::create([
            'user_id' => $user->id,
            'name' => $request->string('name')->toString(),
            'google_review_url' => $request->string('google_review_url')->toString(),
            'timezone' => $request->string('timezone')->toString(),
            'plan' => config('plans.default', 'free'),
        ]);

        $log->handle(
            $business,
            'business.created',
            'Completed onboarding and created the first business.',
            $business,
            $user->id,
        );

        return redirect()->route('dashboard')->with('status', 'onboarding-complete');
    }
}
