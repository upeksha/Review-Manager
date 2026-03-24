<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedbackSubmission extends Model
{
    /** @use HasFactory<\Database\Factories\FeedbackSubmissionFactory> */
    use HasFactory;

    protected $fillable = [
        'business_id',
        'qr_code_id',
        'customer_id',
        'campaign_message_id',
        'rating',
        'name',
        'email',
        'phone',
        'message',
        'status',
        'internal_notes',
        'follow_up_status',
        'follow_up_due_at',
        'last_contacted_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_due_at' => 'datetime',
            'last_contacted_at' => 'datetime',
            'resolved_at' => 'datetime',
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

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function campaignMessage(): BelongsTo
    {
        return $this->belongsTo(CampaignMessage::class);
    }

    public static function statuses(): array
    {
        return [
            'new' => 'New',
            'in_review' => 'In review',
            'follow_up_needed' => 'Follow-up needed',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
        ];
    }

    public static function followUpStatuses(): array
    {
        return [
            'pending' => 'Pending',
            'attempted' => 'Attempted',
            'waiting' => 'Waiting on customer',
            'completed' => 'Completed',
        ];
    }

    public function statusLabel(): string
    {
        return static::statuses()[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }
}
