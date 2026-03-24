<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    /** @use HasFactory<\Database\Factories\CampaignFactory> */
    use HasFactory;

    protected $fillable = [
        'business_id',
        'type',
        'name',
        'status',
        'subject',
        'body',
        'config',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'array',
            'sent_at' => 'datetime',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(CampaignMessage::class);
    }

    public function isReviewRequest(): bool
    {
        return $this->type === 'review_request';
    }

    public function isWinBack(): bool
    {
        return $this->type === 'win_back';
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'win_back' => 'Win-back',
            default => 'Review request',
        };
    }

    public function recipientMode(): string
    {
        return (string) ($this->config['recipient_mode'] ?? 'selected');
    }

    public function inactivityDays(): ?int
    {
        if (! $this->isWinBack()) {
            return null;
        }

        return match ($this->recipientMode()) {
            'inactive_30' => 30,
            'inactive_60' => 60,
            'inactive_90' => 90,
            default => null,
        };
    }

    public function destinationUrl(): ?string
    {
        return $this->config['destination_url'] ?? null;
    }

    public function offerText(): ?string
    {
        return $this->config['offer_text'] ?? null;
    }
}
