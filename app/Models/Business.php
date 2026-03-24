<?php

namespace App\Models;

use App\Support\Plans\Plan;
use App\Support\Plans\PlanCatalog;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Business extends Model
{
    /** @use HasFactory<\Database\Factories\BusinessFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'google_review_url',
        'timezone',
        'logo_path',
        'brand_color',
        'plan',
    ];

    protected static function booted(): void
    {
        static::creating(function (Business $business): void {
            if (! $business->slug) {
                $baseSlug = Str::slug($business->name);
                $slug = $baseSlug;
                $suffix = 2;

                while (static::query()->where('slug', $slug)->exists()) {
                    $slug = "{$baseSlug}-{$suffix}";
                    $suffix++;
                }

                $business->slug = $slug;
            }

            if (! $business->plan) {
                $business->plan = config('plans.default', 'free');
            }

            if (! $business->timezone) {
                $business->timezone = config('app.timezone', 'UTC');
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function qrCodes(): HasMany
    {
        return $this->hasMany(QrCode::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }

    public function campaignMessages(): HasMany
    {
        return $this->hasMany(CampaignMessage::class);
    }

    public function qrScans(): HasMany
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

    public function planDefinition(): Plan
    {
        return app(PlanCatalog::class)->for($this->plan);
    }

    public function limit(string $key, mixed $default = null): mixed
    {
        return $this->planDefinition()->limit($key, $default);
    }

    public function canCreateQrCodes(): bool
    {
        return $this->qrCodes()->count() < $this->limit('max_qr_codes', 0);
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->logo_path ? asset('storage/'.$this->logo_path) : null);
    }
}
