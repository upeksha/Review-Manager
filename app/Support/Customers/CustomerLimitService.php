<?php

namespace App\Support\Customers;

use App\Models\Business;
use Illuminate\Validation\ValidationException;

class CustomerLimitService
{
    public function used(Business $business): int
    {
        return $business->customers()->count();
    }

    public function limit(Business $business): int
    {
        return (int) $business->limit('max_customers', 0);
    }

    public function available(Business $business): int
    {
        return max(0, $this->limit($business) - $this->used($business));
    }

    public function ensureCapacity(Business $business, int $incoming = 1): void
    {
        if ($incoming > $this->available($business)) {
            throw ValidationException::withMessages([
                'customer_limit' => "Your {$business->planDefinition()->name} plan supports up to {$this->limit($business)} customers. Upgrade to add more.",
            ]);
        }
    }
}
