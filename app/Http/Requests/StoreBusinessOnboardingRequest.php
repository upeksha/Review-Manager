<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class StoreBusinessOnboardingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'timezone' => ['required', 'timezone'],
            'google_review_url' => [
                'required',
                'url:https',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $host = Str::lower((string) parse_url((string) $value, PHP_URL_HOST));

                    if (! $host || ! collect([
                        'google.com',
                        'www.google.com',
                        'search.google.com',
                        'g.page',
                    ])->contains(fn (string $allowedHost) => $host === $allowedHost || Str::endsWith($host, '.'.$allowedHost))) {
                        $fail('Enter a valid Google review URL.');
                    }
                },
            ],
        ];
    }

    protected function passedValidation(): void
    {
        if ($this->user()?->hasCompletedOnboarding()) {
            throw ValidationException::withMessages([
                'name' => 'Onboarding has already been completed for this account.',
            ]);
        }
    }
}
