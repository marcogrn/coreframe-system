<?php

declare(strict_types=1);

return [
    [
        'name' => 'home',
        'method' => 'GET',
        'path' => '/',
        'template' => 'home',
        'seo' => [
            'title' => 'Home',
            'description' => 'Blueprint PHP puro per siti vetrina performanti e sicuri.',
            'robots' => 'index,follow,max-image-preview:large',
            'type' => 'WebPage',
        ],
    ],
    [
        'name' => 'about',
        'method' => 'GET',
        'path' => '/about',
        'template' => 'about',
        'seo' => [
            'title' => 'About',
            'description' => 'Informazioni sul progetto CoreFrame System.',
            'robots' => 'index,follow,max-image-preview:large',
            'type' => 'AboutPage',
        ],
    ],
    [
        'name' => 'contact_get',
        'method' => 'GET',
        'path' => '/contatti',
        'template' => 'contact',
        'seo' => [
            'title' => 'Contatti',
            'description' => 'Invia una richiesta informazioni in modo semplice e sicuro.',
            'robots' => 'index,follow,max-image-preview:large',
            'type' => 'ContactPage',
        ],
    ],
    [
        'name' => 'contact_post',
        'method' => 'POST',
        'path' => '/contatti',
        'handler' => 'contact_submit',
    ],
    // Alias opzionale per compatibilita inglese, rediretto verso canonical italiano.
    [
        'name' => 'contact_alias',
        'method' => 'GET',
        'path' => '/contact',
        'handler' => 'contact_alias_redirect',
    ],
];
