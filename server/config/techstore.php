<?php

return [
    'name' => env('APP_NAME', 'TechStore'),
    'whatsapp_number' => env('TECHSTORE_WA_NUMBER', '6281234567890'),
    'admin_allowed_ips' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('TECHSTORE_ADMIN_ALLOWED_IPS', '127.0.0.1,::1'))
    ))),
];
