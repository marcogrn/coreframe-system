<?php

declare(strict_types=1);

function build_seo(array $appConfig, array $pageSeo, string $routePath): array
{
    $siteName = (string) ($appConfig['site_name'] ?? 'CoreFrame System');
    $defaults = $appConfig['seo'] ?? [];
    $title = trim((string) ($pageSeo['title'] ?? $defaults['default_title'] ?? $siteName));

    if (!str_ends_with($title, (string) ($defaults['title_suffix'] ?? ''))) {
        $title .= (string) ($defaults['title_suffix'] ?? '');
    }

    $description = (string) ($pageSeo['description'] ?? $defaults['default_description'] ?? '');
    $canonical = (string) ($pageSeo['canonical'] ?? app_url($appConfig, $routePath));
    $robots = (string) ($pageSeo['robots'] ?? $defaults['default_robots'] ?? 'index,follow');
    $image = (string) ($pageSeo['image'] ?? app_url($appConfig, 'assets/img/logo.svg'));

    return [
        'title' => $title,
        'description' => $description,
        'canonical' => $canonical,
        'robots' => $robots,
        'og' => [
            'type' => (string) ($defaults['og_type'] ?? 'website'),
            'title' => $title,
            'description' => $description,
            'url' => $canonical,
            'image' => $image,
            'site_name' => $siteName,
            'locale' => str_replace('_', '-', (string) ($appConfig['locale'] ?? 'it_IT')),
        ],
        'twitter' => [
            'card' => 'summary_large_image',
            'site' => (string) ($defaults['twitter_site'] ?? ''),
            'title' => $title,
            'description' => $description,
            'image' => $image,
        ],
        'type' => (string) ($pageSeo['type'] ?? 'WebPage'),
    ];
}

function render_seo_tags(array $seo): void
{
    echo '<title>' . e($seo['title']) . '</title>';
    echo '<meta name="description" content="' . e($seo['description']) . '">';
    echo '<meta name="robots" content="' . e($seo['robots']) . '">';
    echo '<link rel="canonical" href="' . e($seo['canonical']) . '">';

    foreach ($seo['og'] as $property => $content) {
        echo '<meta property="og:' . e((string) $property) . '" content="' . e((string) $content) . '">';
    }

    foreach ($seo['twitter'] as $name => $content) {
        if ($content === '') {
            continue;
        }

        echo '<meta name="twitter:' . e((string) $name) . '" content="' . e((string) $content) . '">';
    }
}

function render_jsonld(array $appConfig, array $seo, string $routePath): void
{
    $org = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $appConfig['company']['name'] ?? $appConfig['site_name'],
        'legalName' => $appConfig['company']['legal_name'] ?? $appConfig['site_name'],
        'url' => rtrim((string) ($appConfig['base_url'] ?? ''), '/'),
        'email' => $appConfig['contact_email'] ?? '',
        'telephone' => $appConfig['contact_phone'] ?? '',
        'vatID' => $appConfig['company']['vat'] ?? '',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $appConfig['company']['address'] ?? '',
            'addressCountry' => $appConfig['company']['country'] ?? 'IT',
        ],
        'sameAs' => $appConfig['company']['same_as'] ?? [],
        'logo' => app_url($appConfig, (string) ($appConfig['company']['logo'] ?? '/assets/img/logo.svg')),
    ];

    $website = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $appConfig['site_name'] ?? 'CoreFrame System',
        'url' => rtrim((string) ($appConfig['base_url'] ?? ''), '/'),
        'inLanguage' => $appConfig['language'] ?? 'it',
    ];

    $webPage = [
        '@context' => 'https://schema.org',
        '@type' => $seo['type'] ?? 'WebPage',
        'name' => $seo['title'] ?? '',
        'description' => $seo['description'] ?? '',
        'url' => app_url($appConfig, $routePath),
        'isPartOf' => [
            '@type' => 'WebSite',
            'url' => rtrim((string) ($appConfig['base_url'] ?? ''), '/'),
        ],
    ];

    echo '<script type="application/ld+json">' . json_encode($website, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    echo '<script type="application/ld+json">' . json_encode($org, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
    echo '<script type="application/ld+json">' . json_encode($webPage, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
}
