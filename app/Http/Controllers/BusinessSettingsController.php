<?php

namespace App\Http\Controllers;

use App\Actions\Businesses\UpdateBusinessSettingsAction;
use App\Http\Requests\UpdateBusinessSettingsRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusinessSettingsController extends Controller
{
    public function edit(Request $request): View
    {
        return view('dashboard.settings', [
            'business' => $request->user()->business,
            'timezones' => timezone_identifiers_list(),
        ]);
    }

    public function update(
        UpdateBusinessSettingsRequest $request,
        UpdateBusinessSettingsAction $action,
    ): RedirectResponse {
        $action->handle($request->user()->business, $request->validated());

        return redirect()->route('dashboard.settings')->with('status', 'business-settings-updated');
    }
}
