<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-DEMO-BIMBABRAVO'),
    'client_key' => env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-DEMO-BIMBABRAVO'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => true,
    'is_3ds' => true,
    'simulation_mode' => env('MIDTRANS_SIMULATION_MODE', true),
];
