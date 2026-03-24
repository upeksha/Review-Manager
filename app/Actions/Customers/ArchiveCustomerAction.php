<?php

namespace App\Actions\Customers;

use App\Models\Customer;

class ArchiveCustomerAction
{
    public function handle(Customer $customer): void
    {
        $customer->delete();
    }
}
