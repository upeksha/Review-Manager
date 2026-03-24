<?php

return [
    'subscription_name' => env('BILLING_SUBSCRIPTION_NAME', 'default'),
    'enforce_paid_features' => env('BILLING_ENFORCE_PAID_FEATURES', false),

    'plans' => [
        'growth' => [
            'price_id' => env('STRIPE_PRICE_GROWTH'),
        ],
    ],
];
