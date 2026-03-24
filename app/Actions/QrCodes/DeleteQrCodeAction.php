<?php

namespace App\Actions\QrCodes;

use App\Models\QrCode;
use Illuminate\Validation\ValidationException;

class DeleteQrCodeAction
{
    public function handle(QrCode $qrCode): void
    {
        if (
            $qrCode->scans()->exists()
            || $qrCode->ratingEvents()->exists()
            || $qrCode->feedbackSubmissions()->exists()
        ) {
            throw ValidationException::withMessages([
                'delete' => 'This QR code already has activity, so it cannot be deleted. Deactivate it instead.',
            ]);
        }

        $qrCode->delete();
    }
}
