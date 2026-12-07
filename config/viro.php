<?php

return [
    'default_locale' => 'en',
    'locales' => [
        'en' => ['name' => 'English', 'native' => 'English', 'hreflang' => 'en', 'og' => 'en_US'],
        'id' => ['name' => 'Indonesian', 'native' => 'Bahasa Indonesia', 'hreflang' => 'id', 'og' => 'id_ID'],
    ],
    // Paths reserved for routes (never resolved as pages)
    'reserved' => ['admin', 'products', 'shop', 'cart', 'checkout', 'order', 'payments', 'journal', 'search', 'contact', 'inquiries', 'sitemap.xml', 'robots.txt', 'llms.txt', 'llms-full.txt', 'storage', 'livewire', 'id', 'sitemaps', 'subscribe'],
    // Shop: Midtrans Snap is used only when keys are set; otherwise bank transfer / WhatsApp
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'production' => (bool) env('MIDTRANS_PRODUCTION', false),
    ],
];
