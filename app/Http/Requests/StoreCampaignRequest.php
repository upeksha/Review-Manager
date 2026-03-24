<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasCompletedOnboarding() ?? false;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:review_request,win_back'],
            'name' => ['required', 'string', 'max:120'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'recipient_mode' => ['required', 'string'],
            'customer_ids' => ['array'],
            'customer_ids.*' => ['integer'],
            'offer_text' => ['nullable', 'string', 'max:500'],
            'destination_url' => ['nullable', 'url:http,https', 'max:500'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $type = $this->input('type', 'review_request');
                $recipientMode = $this->input('recipient_mode');

                $allowedModes = match ($type) {
                    'win_back' => ['inactive_30', 'inactive_60', 'inactive_90'],
                    default => ['selected', 'all_active'],
                };

                if (! in_array($recipientMode, $allowedModes, true)) {
                    $validator->errors()->add('recipient_mode', 'Choose a valid recipient segment for this campaign type.');
                }

                if ($type === 'review_request' && $recipientMode === 'selected' && empty($this->input('customer_ids', []))) {
                    $validator->errors()->add('customer_ids', 'Select at least one customer or choose all active customers.');
                }
            },
        ];
    }
}
