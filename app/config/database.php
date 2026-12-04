<?php
// app/config/database.php

return [
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => (int) env('DB_PORT', 3306),
    'dbname' => env('DB_NAME', 'lumiere_spa'),
    'username' => env('DB_USER', 'root'),
    'password' => env('DB_PASS', ''),
    'charset' => env('DB_CHARSET', 'utf8mb4'),
    'ssl' => filter_var(env('DB_SSL', false), FILTER_VALIDATE_BOOLEAN),
    'ssl_ca' => (string) env('DB_SSL_CA', ''),
    'ssl_verify' => filter_var(env('DB_SSL_VERIFY', false), FILTER_VALIDATE_BOOLEAN),
];
