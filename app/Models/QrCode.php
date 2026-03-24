<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class QrCode extends Model
{
    /** @use HasFactory<\Database\Factories\QrCodeFactory> */
    use HasFactory;

    protected $fillable = [
        'business_id',
        'name',
        'slug',
        'token',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (QrCode $qrCode): void {
            if (! $qrCode->slug || $qrCode->isDirty('name')) {
                $baseSlug = Str::slug($qrCode->name);
                $slug = $baseSlug;
                $suffix = 2;

                while (
                    static::query()
                        ->where('business_id', $qrCode->business_id)
                        ->where('slug', $slug)
                        ->when($qrCode->exists, fn ($query) => $query->whereKeyNot($qrCode->getKey()))
                        ->exists()
                ) {
                    $slug = "{$baseSlug}-{$suffix}";
                    $suffix++;
                }

                $qrCode->slug = $slug;
            }

            if (! $qrCode->token) {
                do {
                    $token = Str::lower(Str::random(12));
                } while (static::query()->where('token', $token)->exists());

                $qrCode->token = $token;
            }
        });
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function scans(): HasMany
    {
        return $this->hasMany(QrScan::class);
    }

    public function ratingEvents(): HasMany
    {
        return $this->hasMany(RatingEvent::class);
    }

    public function feedbackSubmissions(): HasMany
    {
        return $this->hasMany(FeedbackSubmission::class);
    }

    public function publicUrl(): string
    {
        return route('public.qr.show', $this->token);
    }
}
