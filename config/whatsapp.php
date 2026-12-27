<?php

return [
    'required' => env('WHATSAPP_OTP_REQUIRED', false),
    'token' => env('WHATSAPP_ACCESS_TOKEN'),
    'phone_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
    'version' => env('WHATSAPP_GRAPH_VERSION', 'v27.0'),
    'template' => env('WHATSAPP_OTP_TEMPLATE'),
    'language' => env('WHATSAPP_TEMPLATE_LANGUAGE', 'id'),
];
