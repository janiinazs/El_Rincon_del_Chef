<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => [
        'http://localhost:5173',
        'http://192.168.18.53:5173',
        'http://192.168.18.53', 
        'https://0e1f3bc5068c.ngrok-free.app',
        'https://a1002c0c193a.ngrok-free.app',
        'https://kiwi-settled-usefully.ngrok-free.app',
    ],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];

