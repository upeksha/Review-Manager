<?php

namespace App\Actions\Businesses;

use App\Models\Business;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateBusinessSettingsAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Business $business, array $data): Business
    {
        $attributes = [
            'name' => $data['name'],
            'google_review_url' => $data['google_review_url'],
            'timezone' => $data['timezone'],
            'brand_color' => $data['brand_color'] ?? null,
        ];

        if (! empty($data['remove_logo']) && $business->logo_path) {
            Storage::disk('public')->delete($business->logo_path);
            $attributes['logo_path'] = null;
        }

        if (($data['logo'] ?? null) instanceof UploadedFile) {
            if ($business->logo_path) {
                Storage::disk('public')->delete($business->logo_path);
            }

            $attributes['logo_path'] = $data['logo']->store('business-logos', 'public');
        }

        $business->update($attributes);

        return $business->refresh();
    }
}
