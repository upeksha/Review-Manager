<?php

namespace App\Actions\QrCodes;

use App\Models\QrCode;

class UpdateQrCodeAction
{
    public function handle(QrCode $qrCode, string $name): QrCode
    {
        $qrCode->update([
            'name' => $name,
            'slug' => null,
        ]);

        return $qrCode->refresh();
    }
}
