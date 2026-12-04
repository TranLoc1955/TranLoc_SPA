<?php
// app/config/app.php

return [
    'name'          => env('APP_NAME', 'TranLoc SPA'),
    'company_name'  => env('APP_COMPANY_NAME', 'CONG TY TNHH CNPM SPA'),
    'email'         => env('APP_EMAIL', 'tranlocqb05@gmail.com'),
    'hotline'       => env('APP_HOTLINE', '0778591167'),
    'address'       => env('APP_ADDRESS', '150/8 Nguyễn Như Hạnh, Thanh Khê, Đà Nẵng'),
    'opening_hours' => env('APP_OPENING_HOURS', '08:00 - 20:30'),
    'env'           => env('APP_ENV', 'local'),
    'debug'         => filter_var(env('APP_DEBUG', true), FILTER_VALIDATE_BOOLEAN),
    'url'           => rtrim(env('APP_URL', 'http://localhost'), '/'),
    'session'       => [
        'name'     => env('SESSION_NAME', 'LUMIERE_SESSION'),
        'lifetime' => (int) env('SESSION_LIFETIME', 7200),
    ],
    'gemini'        => [
        'api_key' => env('GEMINI_API_KEY', ''),
        'model'   => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
    ]
];
