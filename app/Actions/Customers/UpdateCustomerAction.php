<?php

namespace App\Actions\Customers;

use App\Models\Customer;
use App\Support\Customers\CustomerNormalizer;
use Illuminate\Validation\ValidationException;

class UpdateCustomerAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Customer $customer, array $data): Customer
    {
        $emailNormalized = CustomerNormalizer::email($data['email'] ?? null);
        $phoneNormalized = CustomerNormalizer::phone($data['phone'] ?? null);

        $query = $customer->business->customers()->whereNull('deleted_at')->whereKeyNot($customer->id);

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

        $customer->update([
            'first_name' => $data['first_name'] ?? null,
            'last_name' => $data['last_name'] ?? null,
            'email' => $data['email'] ?? null,
            'email_normalized' => $emailNormalized,
            'phone' => $data['phone'] ?? null,
            'phone_normalized' => $phoneNormalized,
            'tags' => CustomerNormalizer::tags($data['tags'] ?? null),
            'notes' => $data['notes'] ?? null,
            'last_visit_at' => $data['last_visit_at'] ?? null,
            'opted_out_at' => ! empty($data['opted_out']) ? ($customer->opted_out_at ?? now()) : null,
        ]);

        return $customer->refresh();
    }
}
