<?php

namespace App\Actions\QrCodes;

use App\Models\QrCode;

class ToggleQrCodeAction
{
    public function handle(QrCode $qrCode): QrCode
    {
        $qrCode->update([
            'is_active' => ! $qrCode->is_active,
        ]);

        return $qrCode->refresh();
    }
}
