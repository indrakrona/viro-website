<?php

return [
    'default_locale' => 'en',
    'locales' => [
        'en' => ['name' => 'English', 'native' => 'English', 'hreflang' => 'en', 'og' => 'en_US'],
        'id' => ['name' => 'Indonesian', 'native' => 'Bahasa Indonesia', 'hreflang' => 'id', 'og' => 'id_ID'],
    ],
    // Paths reserved for routes (never resolved as pages or brands)
    'reserved' => ['admin', 'products', 'projects', 'journal', 'experience', 'search', 'contact', 'inquiries', 'sitemap.xml', 'robots.txt', 'llms.txt', 'llms-full.txt', 'storage', 'livewire', 'id', 'sitemaps', 'subscribe'],
];
