<?php

return [
    'enabled' => env('SEPAY_ENABLED', false),
    'mode' => env('SEPAY_MODE', 'sandbox'),
    'webhook_key' => env('SEPAY_WEBHOOK_KEY'),

    'sandbox_database' => env('SEPAY_SANDBOX_DATABASE'),
    'sandbox_gateway' => env('SEPAY_SANDBOX_GATEWAY'),
    'sandbox_bank_bin' => env('SEPAY_SANDBOX_BANK_BIN'),
    'sandbox_account' => env('SEPAY_SANDBOX_ACCOUNT'),
];
