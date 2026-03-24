<?php

namespace App\Actions\QrCodes;

use App\Actions\ActivityLogs\LogActivityAction;
use App\Models\Business;
use App\Models\QrCode;
use Illuminate\Validation\ValidationException;

class CreateQrCodeAction
{
    public function __construct(
        protected LogActivityAction $log,
    ) {
    }

    public function handle(Business $business, string $name): QrCode
    {
        if (! $business->canCreateQrCodes()) {
            throw ValidationException::withMessages([
                'name' => "Your {$business->planDefinition()->name} plan supports up to {$business->limit('max_qr_codes')} QR code(s). Upgrade to add more.",
            ]);
        }

        $qrCode = $business->qrCodes()->create([
            'name' => $name,
            'is_active' => true,
        ]);

        $this->log->handle(
            $business,
            'qr.created',
            "Created QR code {$qrCode->name}.",
            $qrCode,
            $business->user_id,
        );

        return $qrCode;
    }
}
