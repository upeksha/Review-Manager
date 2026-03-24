<?php

namespace App\Actions\PublicQr;

use App\Models\QrCode;

class RecordQrScanAction
{
    public function handle(QrCode $qrCode, ?string $userAgent, ?string $ip): void
    {
        $qrCode->scans()->create([
            'business_id' => $qrCode->business_id,
            'scanned_at' => now(),
            'user_agent' => $userAgent,
            'ip_hash' => $ip ? hash_hmac('sha256', $ip, config('app.key')) : null,
        ]);
    }
}
