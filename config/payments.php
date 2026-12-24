<?php

return [
    /*
     * Sandbox mode is the default on purpose: the drivers that ship with this
     * repository do not call a real provider. Turning it off is not enough to
     * go live - each adapter needs its own merchant credentials (see README).
     */
    'sandbox' => (bool) env('PAYMENT_SANDBOX', true),

    /*
     * Shared secret used to sign payment webhooks. In production this is the
     * provider's security key; in sandbox any value works.
     */
    'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET', 'sandbox-secret'),

    'gateways' => [
        'cod' => [
            'enabled' => (bool) env('PAYMENT_COD_ENABLED', true),
        ],

        'instapay' => [
            'enabled' => (bool) env('PAYMENT_INSTAPAY_ENABLED', true),
            'handle' => env('INSTAPAY_HANDLE', 'dolab@instapay'),
            'account_name' => env('INSTAPAY_ACCOUNT_NAME', 'دولاب للتجارة الإلكترونية'),
        ],

        'fawry' => [
            'enabled' => (bool) env('PAYMENT_FAWRY_ENABLED', true),
            'merchant_code' => env('FAWRY_MERCHANT_CODE', 'SANDBOX-01'),
            'security_key' => env('FAWRY_SECURITY_KEY', ''),
            'reference_ttl_hours' => (int) env('FAWRY_REFERENCE_TTL_HOURS', 48),
        ],
    ],
];
