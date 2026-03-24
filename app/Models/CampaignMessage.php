<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CampaignMessage extends Model
{
    /** @use HasFactory<\Database\Factories\CampaignMessageFactory> */
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'business_id',
        'customer_id',
        'token',
        'status',
        'sent_at',
        'opened_at',
        'clicked_at',
        'reminder_sent_at',
        'failure_reason',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'opened_at' => 'datetime',
            'clicked_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (CampaignMessage $message): void {
            if ($message->token) {
                return;
            }

            do {
                $token = Str::lower(Str::random(32));
            } while (static::query()->where('token', $token)->exists());

            $message->token = $token;
        });
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function ratingEvents(): HasMany
    {
        return $this->hasMany(RatingEvent::class);
    }

    public function feedbackSubmissions(): HasMany
    {
        return $this->hasMany(FeedbackSubmission::class);
    }
}
