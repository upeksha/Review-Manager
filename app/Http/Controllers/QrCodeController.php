<?php

namespace App\Http\Controllers;

use App\Actions\QrCodes\CreateQrCodeAction;
use App\Actions\QrCodes\DeleteQrCodeAction;
use App\Actions\QrCodes\ToggleQrCodeAction;
use App\Actions\QrCodes\UpdateQrCodeAction;
use App\Http\Requests\StoreQrCodeRequest;
use App\Http\Requests\UpdateQrCodeRequest;
use App\Models\QrCode;
use App\Support\QrCodes\QrCodeAssetRenderer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class QrCodeController extends Controller
{
    public function index(Request $request): View
    {
        $business = $request->user()->business;

        $qrCodes = $business->qrCodes()
            ->withCount(['scans', 'ratingEvents', 'feedbackSubmissions'])
            ->latest()
            ->get();

        return view('qr-codes.index', [
            'business' => $business,
            'qrCodes' => $qrCodes,
            'canCreate' => $business->canCreateQrCodes(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('qr-codes.create', [
            'business' => $request->user()->business,
        ]);
    }

    public function store(StoreQrCodeRequest $request, CreateQrCodeAction $action): RedirectResponse
    {
        $action->handle($request->user()->business, $request->string('name')->toString());

        return redirect()->route('dashboard.qr-codes')->with('status', 'qr-code-created');
    }

    public function edit(Request $request, QrCode $qrCode): View
    {
        $this->authorizeOwnership($request, $qrCode);

        return view('qr-codes.edit', [
            'business' => $request->user()->business,
            'qrCode' => $qrCode,
        ]);
    }

    public function update(UpdateQrCodeRequest $request, QrCode $qrCode, UpdateQrCodeAction $action): RedirectResponse
    {
        $this->authorizeOwnership($request, $qrCode);

        $action->handle($qrCode, $request->string('name')->toString());

        return redirect()->route('dashboard.qr-codes')->with('status', 'qr-code-updated');
    }

    public function toggle(Request $request, QrCode $qrCode, ToggleQrCodeAction $action): RedirectResponse
    {
        $this->authorizeOwnership($request, $qrCode);

        $qrCode = $action->handle($qrCode);

        return redirect()->route('dashboard.qr-codes')
            ->with('status', $qrCode->is_active ? 'qr-code-activated' : 'qr-code-deactivated');
    }

    public function destroy(Request $request, QrCode $qrCode, DeleteQrCodeAction $action): RedirectResponse
    {
        $this->authorizeOwnership($request, $qrCode);

        $action->handle($qrCode);

        return redirect()->route('dashboard.qr-codes')->with('status', 'qr-code-deleted');
    }

    public function downloadPng(Request $request, QrCode $qrCode, QrCodeAssetRenderer $renderer): Response
    {
        $this->authorizeOwnership($request, $qrCode);

        return response($renderer->png($qrCode), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="'.$qrCode->slug.'.png"',
        ]);
    }

    public function downloadSvg(Request $request, QrCode $qrCode, QrCodeAssetRenderer $renderer): Response
    {
        $this->authorizeOwnership($request, $qrCode);

        return response($renderer->svg($qrCode), 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="'.$qrCode->slug.'.svg"',
        ]);
    }

    protected function authorizeOwnership(Request $request, QrCode $qrCode): void
    {
        abort_unless($qrCode->business_id === $request->user()->business->id, 403);
    }
}
