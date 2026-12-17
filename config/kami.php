<?php

return [
    'business_documents' => [
        'extensions' => ['pdf', 'jpg', 'jpeg', 'png'],
        'max_kilobytes' => 5120,
    ],
    'admin' => [
        'name' => env('DEMO_ADMIN_NAME', 'Administrator'),
        'email' => env('DEMO_ADMIN_EMAIL'),
        'password' => env('DEMO_ADMIN_PASSWORD'),
    ],
];
