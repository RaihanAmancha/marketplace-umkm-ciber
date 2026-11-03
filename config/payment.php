<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Payment Gateway
    |--------------------------------------------------------------------------
    |
    | Supported: "qris_static", "midtrans", "tripay", "xendit"
    |
    | qris_static is fully manual: the customer scans a static QRIS image,
    | uploads a payment proof, and finance verifies it. The other gateways
    | are API-based and become active once their credentials are set.
    |
    */

    'default' => env('PAYMENT_GATEWAY', 'qris_static'),

    /*
    |--------------------------------------------------------------------------
    | Invoice Lifetime
    |--------------------------------------------------------------------------
    */

    'invoice_ttl_hours' => (int) env('PAYMENT_INVOICE_TTL_HOURS', 24),

    /*
    |--------------------------------------------------------------------------
    | Platform Fee
    |--------------------------------------------------------------------------
    |
    | Percentage deducted from each UMKM's gross revenue per order.
    |
    */

    'platform_fee_percent' => (float) env('PAYMENT_PLATFORM_FEE_PERCENT', 5),

    /*
    |--------------------------------------------------------------------------
    | Gateway Credentials
    |--------------------------------------------------------------------------
    */

    'gateways' => [

        'midtrans' => [
            'server_key' => env('MIDTRANS_SERVER_KEY'),
            'client_key' => env('MIDTRANS_CLIENT_KEY'),
            'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        ],

        'tripay' => [
            'api_key' => env('TRIPAY_API_KEY'),
            'private_key' => env('TRIPAY_PRIVATE_KEY'),
            'merchant_code' => env('TRIPAY_MERCHANT_CODE'),
            'is_production' => (bool) env('TRIPAY_IS_PRODUCTION', false),
        ],

        'xendit' => [
            'secret_key' => env('XENDIT_SECRET_KEY'),
            'callback_token' => env('XENDIT_CALLBACK_TOKEN'),
        ],

    ],

];
