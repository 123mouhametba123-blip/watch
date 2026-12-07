<?php

$sandbox = filter_var(env('PAYDUNYA_SANDBOX', true), FILTER_VALIDATE_BOOLEAN);

return [
    'sandbox' => $sandbox,

    'base_url' => env(
        'PAYDUNYA_BASE_URL',
        $sandbox
            ? 'https://app.paydunya.com/sandbox-api/v1'
            : 'https://app.paydunya.com/api/v1',
    ),

    'master_key' => env('PAYDUNYA_MASTER_KEY'),
    'public_key' => env('PAYDUNYA_PUBLIC_KEY'),
    'private_key' => env('PAYDUNYA_PRIVATE_KEY'),
    'token' => env('PAYDUNYA_TOKEN'),

    'frontend_url' => env('FRONTEND_URL', 'http://localhost:5173'),

    'store' => [
        'name' => env('PAYDUNYA_STORE_NAME', 'Maison Aurum'),
        'tagline' => env('PAYDUNYA_STORE_TAGLINE', "Montres d'exception"),
        'phone' => env('PAYDUNYA_STORE_PHONE', '+221770000000'),
        'website' => env('PAYDUNYA_STORE_WEBSITE', env('FRONTEND_URL', 'http://localhost:5173')),
    ],
];
