<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RatingEvent extends Model
{
    /** @use HasFactory<\Database\Factories\RatingEventFactory> */
    use HasFactory;

    protected $fillable = [
        'business_id',
        'qr_code_id',
        'customer_id',
        'campaign_message_id',
        'source',
        'rating',
        'redirected_to_google',
    ];

    protected function casts(): array
    {
        return [
            'redirected_to_google' => 'boolean',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function qrCode(): BelongsTo
    {
        return $this->belongsTo(QrCode::class);
    }

    public function campaignMessage(): BelongsTo
    {
        return $this->belongsTo(CampaignMessage::class);
    }
}
