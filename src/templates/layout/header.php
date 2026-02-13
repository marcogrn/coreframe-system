<?php

declare(strict_types=1);
?>
<header class="site-header">
    <div class="container header-wrap">
        <a class="brand" href="/" aria-label="Torna alla home"><?= e((string) $appConfig['site_name']) ?></a>
        <?php require base_path('src/templates/layout/navbar.php'); ?>
    </div>
</header>
<main id="contenuto" class="container" tabindex="-1">
