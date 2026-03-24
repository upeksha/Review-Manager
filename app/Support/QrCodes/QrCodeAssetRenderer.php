<?php

namespace App\Support\QrCodes;

use App\Models\QrCode;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;

class QrCodeAssetRenderer
{
    public function png(QrCode $qrCode): string
    {
        return (new Builder(
            writer: new PngWriter(),
            data: $qrCode->publicUrl(),
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 900,
            margin: 20,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        ))
            ->build()
            ->getString();
    }

    public function svg(QrCode $qrCode): string
    {
        return (new Builder(
            writer: new SvgWriter(),
            data: $qrCode->publicUrl(),
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 900,
            margin: 20,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        ))
            ->build()
            ->getString();
    }
}
