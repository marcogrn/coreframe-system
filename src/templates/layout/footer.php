<?php

declare(strict_types=1);
?>
</main>
<footer class="site-footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> <?= e((string) ($appConfig['company']['legal_name'] ?? $appConfig['site_name'])) ?></p>
        <p><a href="mailto:<?= e((string) $appConfig['contact_email']) ?>"><?= e((string) $appConfig['contact_email']) ?></a></p>
    </div>
</footer>
