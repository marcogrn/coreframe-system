<?php

declare(strict_types=1);
?>
<!doctype html>
<html lang="<?= e((string) ($appConfig['language'] ?? 'it')) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php render_seo_tags($seo); ?>
    <?php render_jsonld($appConfig, $seo, (string) ($routePath ?? '/')); ?>
    <link rel="preload" href="<?= e(app_path($appConfig, '/assets/css/app.min.css')) ?>" as="style">
    <link rel="stylesheet" href="<?= e(app_path($appConfig, '/assets/css/app.min.css')) ?>">
</head>
<body>
<a class="skip-link" href="#contenuto">Salta al contenuto principale</a>
