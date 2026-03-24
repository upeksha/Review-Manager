<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateBusinessSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasCompletedOnboarding() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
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
            'timezone' => ['required', 'timezone'],
            'brand_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ];
    }
}
