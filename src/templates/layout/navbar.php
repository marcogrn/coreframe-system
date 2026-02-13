<?php

declare(strict_types=1);

$menu = $appConfig['menu'] ?? [];
?>
<nav aria-label="Menu principale">
    <ul class="menu">
        <?php foreach ($menu as $item): ?>
            <?php
            $path = (string) ($item['path'] ?? '/');
            $isActive = $path === ($currentPath ?? '');
            ?>
            <li>
                <a href="<?= e(app_path($appConfig, $path)) ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <?= e((string) ($item['label'] ?? 'Link')) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
