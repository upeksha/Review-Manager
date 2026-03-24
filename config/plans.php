<?php

return [
    'default' => 'free',

    'free' => [
        'name' => 'Free',
        'limits' => [
            'max_customers' => 100,
            'max_qr_codes' => 1,
            'allow_email_campaigns' => false,
            'remove_branding' => false,
        ],
    ],

    'growth' => [
        'name' => 'Growth',
        'limits' => [
            'max_customers' => 1000,
            'max_qr_codes' => 5,
            'allow_email_campaigns' => true,
            'remove_branding' => true,
        ],
    ],
];
