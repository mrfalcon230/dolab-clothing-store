<?php

return [
    'name' => env('STORE_NAME', 'دولاب'),

    'tagline' => 'هدوم بسيطة، مقاسات حقيقية.',

    /*
     * The shop's WhatsApp number, digits only, with the country code.
     * Every "order on WhatsApp" button builds a wa.me link from it.
     */
    'whatsapp' => env('STORE_WHATSAPP', ''),

    'email' => env('STORE_EMAIL', 'hello@dolab.test'),

    'support_hours' => 'كل يوم من ١٠ الصبح لـ ١٠ بالليل',

    /*
     * Orders at or above this subtotal ship for free. Set to 0 to always
     * charge the governorate rate.
     */
    'free_shipping_threshold_minor' => (int) env('STORE_FREE_SHIPPING_MINOR', 150000),

    /*
     * Optional: shown in the footer when set.
     */
    'github' => env('STORE_GITHUB_URL', ''),
];
