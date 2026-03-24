<?php

return [
    'recent_days' => 30,
    'inactive_days' => 90,

    'import' => [
        'max_kb' => 2048,
        'allowed_headers' => [
            'first_name',
            'last_name',
            'email',
            'phone',
            'last_visit_at',
            'tags',
            'notes',
        ],
    ],
];
