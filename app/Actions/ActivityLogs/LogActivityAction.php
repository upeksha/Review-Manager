<?php

namespace App\Actions\ActivityLogs;

use App\Models\Business;
use Illuminate\Database\Eloquent\Model;

class LogActivityAction
{
    /**
     * @param  array<string, mixed>  $properties
     */
    public function handle(
        Business $business,
        string $event,
        string $description,
        ?Model $subject = null,
        ?int $userId = null,
        array $properties = [],
    ): void {
        $business->activityLogs()->create([
            'user_id' => $userId,
            'event' => $event,
            'description' => $description,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'properties' => $properties,
        ]);
    }
}
