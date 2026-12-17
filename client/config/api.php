<?php

$apiUrl = rtrim((string) env('TECHSTORE_API_URL', 'http://127.0.0.1:8000/api/v1'), '/');
$serverUrl = preg_replace('#/api/v1$#', '', $apiUrl);

return [
    'base_url' => $apiUrl,
    'server_url' => rtrim((string) $serverUrl, '/'),
    'timeout' => (int) env('TECHSTORE_API_TIMEOUT', 30),
];
