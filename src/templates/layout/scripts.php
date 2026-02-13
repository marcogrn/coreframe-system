<?php

declare(strict_types=1);

$isContactPage = ($currentPath ?? '') === '/contatti';
$recaptchaEnabled = (bool) ($recaptchaConfig['enabled'] ?? false);
$recaptchaSiteKey = (string) ($recaptchaConfig['site_key'] ?? '');
?>
<script src="<?= e(app_path($appConfig, '/assets/js/app.min.js')) ?>" defer></script>
<?php if ($isContactPage && $recaptchaEnabled && $recaptchaSiteKey !== ''): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>
</body>
</html>
