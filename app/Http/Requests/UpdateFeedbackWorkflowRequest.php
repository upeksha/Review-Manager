<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFeedbackWorkflowRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasCompletedOnboarding() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['new', 'in_review', 'follow_up_needed', 'resolved', 'closed'])],
            'internal_notes' => ['nullable', 'string', 'max:5000'],
            'follow_up_status' => ['nullable', Rule::in(['pending', 'attempted', 'waiting', 'completed'])],
            'follow_up_due_at' => ['nullable', 'date'],
            'last_contacted_at' => ['nullable', 'date'],
        ];
    }
}
