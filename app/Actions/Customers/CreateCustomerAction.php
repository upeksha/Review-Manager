<?php

namespace App\Actions\Customers;

use App\Models\Business;
use App\Models\Customer;
use App\Support\Customers\CustomerLimitService;
use App\Support\Customers\CustomerNormalizer;
use Illuminate\Validation\ValidationException;

class CreateCustomerAction
{
    public function __construct(
        protected CustomerLimitService $limits,
    ) {
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Business $business, array $data): Customer
    {
        $this->limits->ensureCapacity($business);

        [$emailNormalized, $phoneNormalized] = $this->normalizedContact($data);
        $this->ensureUnique($business, $emailNormalized, $phoneNormalized);

        return $business->customers()->create([
            'first_name' => $data['first_name'] ?? null,
            'last_name' => $data['last_name'] ?? null,
            'email' => $data['email'] ?? null,
            'email_normalized' => $emailNormalized,
            'phone' => $data['phone'] ?? null,
            'phone_normalized' => $phoneNormalized,
            'tags' => CustomerNormalizer::tags($data['tags'] ?? null),
            'notes' => $data['notes'] ?? null,
            'last_visit_at' => $data['last_visit_at'] ?? null,
            'opted_out_at' => ! empty($data['opted_out']) ? now() : null,
        ]);
    }

    protected function ensureUnique(Business $business, ?string $emailNormalized, ?string $phoneNormalized, ?int $ignoreId = null): void
    {
        $query = $business->customers()->whereNull('deleted_at');

        if ($ignoreId) {
            $query->whereKeyNot($ignoreId);
        }

        if ($emailNormalized && (clone $query)->where('email_normalized', $emailNormalized)->exists()) {
            throw ValidationException::withMessages([
                'email' => 'A customer with this email already exists for your business.',
            ]);
        }

        if ($phoneNormalized && (clone $query)->where('phone_normalized', $phoneNormalized)->exists()) {
            throw ValidationException::withMessages([
                'phone' => 'A customer with this phone already exists for your business.',
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{0: ?string, 1: ?string}
     */
    protected function normalizedContact(array $data): array
    {
        return [
            CustomerNormalizer::email($data['email'] ?? null),
            CustomerNormalizer::phone($data['phone'] ?? null),
        ];
    }
}
