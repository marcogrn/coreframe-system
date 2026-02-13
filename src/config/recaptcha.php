<?php

declare(strict_types=1);

return [
    // Disabilitato di default: abilitalo in produzione con chiavi reali.
    'enabled' => (bool) getenv('RECAPTCHA_ENABLED'),
    'version' => 'v2',
    'site_key' => getenv('RECAPTCHA_SITE_KEY') ?: '',
    'secret_key' => getenv('RECAPTCHA_SECRET_KEY') ?: '',
    'verify_url' => 'https://www.google.com/recaptcha/api/siteverify',
    'timeout' => 4,
    'min_score' => 0.5,
    'action' => 'contact_form',
];
