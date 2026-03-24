<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'business_id',
        'first_name',
        'last_name',
        'email',
        'email_normalized',
        'phone',
        'phone_normalized',
        'tags',
        'notes',
        'last_visit_at',
        'opted_out_at',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'last_visit_at' => 'datetime',
            'opted_out_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function campaignMessages(): HasMany
    {
        return $this->hasMany(CampaignMessage::class);
    }

    public function scopeForBusiness(Builder $query, int $businessId): Builder
    {
        return $query->where('business_id', $businessId);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term) {
            return $query;
        }

        $term = trim($term);
        $tokens = array_values(array_filter(preg_split('/\s+/', $term) ?: []));

        return $query->where(function (Builder $query) use ($term, $tokens): void {
            $query->where(function (Builder $query) use ($tokens): void {
                foreach ($tokens as $token) {
                    $query->where(function (Builder $query) use ($token): void {
                        $query->where('first_name', 'like', '%'.$token.'%')
                            ->orWhere('last_name', 'like', '%'.$token.'%');
                    });
                }
            })
                ->orWhere(function (Builder $query) use ($term): void {
                    $query->where('first_name', 'like', '%'.$term.'%')
                        ->orWhere('last_name', 'like', '%'.$term.'%');
                })
                ->orWhere('email', 'like', '%'.$term.'%')
                ->orWhere('phone', 'like', '%'.$term.'%');
        });
    }

    public function scopeFilter(Builder $query, string $filter): Builder
    {
        return match ($filter) {
            'recent' => $query->where(function (Builder $query): void {
                $query->where('created_at', '>=', now()->subDays(config('customers.recent_days')))
                    ->orWhere('last_visit_at', '>=', now()->subDays(config('customers.recent_days')));
            }),
            'inactive' => $query->whereRaw(
                "coalesce(last_visit_at, created_at) < ?",
                [now()->subDays(config('customers.inactive_days'))->toDateTimeString()]
            ),
            'opted-out' => $query->whereNotNull('opted_out_at'),
            default => $query,
        };
    }

    public function fullName(): string
    {
        $name = trim(implode(' ', array_filter([$this->first_name, $this->last_name])));

        return $name !== '' ? $name : 'Unnamed customer';
    }
}
