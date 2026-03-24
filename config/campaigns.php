<?php

return [
    'review_request' => [
        'default_subject' => 'Could you share a quick review for {business_name}?',
        'default_body' => "Hi {customer_name},\n\nThanks for visiting {business_name}. If you have a minute, we'd love your feedback.\n\nUse the link below to rate your experience:\n{review_link}\n\nThank you,\n{business_name}",
        'cta_label' => 'Leave a review',
    ],
    'win_back' => [
        'default_subject' => 'We would love to welcome you back to {business_name}',
        'default_body' => "Hi {customer_name},\n\nIt has been a little while since your last visit to {business_name}. We would love to see you again.\n\n{offer_text}\n\nUse the link below when you are ready:\n{comeback_link}\n\nSee you soon,\n{business_name}",
        'cta_label' => 'Come back and see us',
        'fallback_heading' => 'We would love to welcome you back',
    ],
];
