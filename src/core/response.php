<?php

declare(strict_types=1);

function render_page(string $templateName, array $viewData = []): void
{
    $templateFile = base_path('src/templates/pages/' . $templateName . '.php');

    if (!is_file($templateFile)) {
        http_response_code(500);
        echo 'Template non trovato.';
        return;
    }

    extract($viewData, EXTR_SKIP);

    require base_path('src/templates/layout/head.php');
    require base_path('src/templates/layout/header.php');
    require $templateFile;
    require base_path('src/templates/layout/footer.php');
    require base_path('src/templates/layout/scripts.php');
}

function render_not_found(array $appConfig): never
{
    http_response_code(404);

    $seo = build_seo(
        appConfig: $appConfig,
        pageSeo: [
            'title' => '404 - Pagina non trovata',
            'description' => 'La pagina richiesta non e disponibile.',
            'robots' => 'noindex,nofollow',
            'type' => 'WebPage',
            'canonical' => app_url($appConfig, $_SERVER['REQUEST_URI'] ?? '/'),
        ],
        routePath: '/404'
    );

    render_page('about', [
        'appConfig' => $appConfig,
        'recaptchaConfig' => [],
        'seo' => $seo,
        'currentPath' => '/404',
        'pageTitle' => '404',
        'pageText' => 'La risorsa richiesta non esiste.',
        'is404' => true,
    ]);

    exit;
}

function minify_html_output(string $html): string
{
    // Conserva i blocchi dove la minificazione aggressiva potrebbe rompere il contenuto.
    $preserved = [];
    $html = preg_replace_callback(
        '#<(pre|textarea|script)([^>]*)>.*?</\1>#is',
        static function (array $matches) use (&$preserved): string {
            $key = '__COREFRAME_BLOCK_' . count($preserved) . '__';
            $preserved[$key] = $matches[0];
            return $key;
        },
        $html
    ) ?? $html;

    $html = preg_replace('/<!--(?!\[if).*?-->/s', '', $html) ?? $html;
    $html = preg_replace('/>\s+</', '><', $html) ?? $html;
    foreach ($preserved as $key => $block) {
        $html = str_replace($key, $block, $html);
    }

    return trim($html);
}
