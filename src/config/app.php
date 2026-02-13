<?php

declare(strict_types=1);

return [
    // Configurazione generale del brand/progetto.
    'site_name' => 'CoreFrame System',
    'site_tagline' => 'Blueprint PHP minimale per siti vetrina e portfolio',
    'base_url' => getenv('APP_BASE_URL') ?: 'https://example.com',
    // Es: '/coreframe-system' se il progetto e pubblicato in sottocartella.
    'base_path' => getenv('APP_BASE_PATH') ?: '',
    'locale' => 'it_IT',
    'timezone' => 'Europe/Rome',
    'language' => 'it',
    'contact_email' => 'info@example.com',
    'contact_phone' => '+39 000 000 0000',

    // Dati aziendali usati anche nei metadati SEO/JSON-LD.
    'company' => [
        'name' => 'CoreFrame Studio',
        'legal_name' => 'CoreFrame Studio S.r.l.',
        'vat' => 'IT00000000000',
        'address' => 'Via Esempio 1, 20100 Milano (MI), Italia',
        'country' => 'IT',
        'same_as' => [
            'https://www.linkedin.com/company/example',
            'https://github.com/example',
        ],
        'logo' => '/assets/img/logo.svg',
    ],

    // Menu principale configurabile da un solo punto.
    'menu' => [
        ['label' => 'Home', 'path' => '/'],
        ['label' => 'About', 'path' => '/about'],
        ['label' => 'Contatti', 'path' => '/contatti'],
    ],

    // Default SEO globali.
    'seo' => [
        'default_title' => 'CoreFrame System',
        'title_suffix' => ' | CoreFrame System',
        'default_description' => 'Blueprint PHP minimale, sicura e veloce per siti vetrina.',
        'default_robots' => 'index,follow,max-image-preview:large',
        'twitter_site' => '@example',
        'og_type' => 'website',
    ],

    // Opzioni di sicurezza base lato applicazione.
    'security' => [
        'session_name' => 'coreframe_session',
        'csrf_ttl' => 3600,
        'rate_limit_seconds' => 20,
    ],

    // Feature toggle applicativi.
    'features' => [
        'html_minify' => true,
    ],
];
