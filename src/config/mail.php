<?php

declare(strict_types=1);

return [
    // Config base con mail(). Futuro switch a SMTP documentato in docs.
    'transport' => 'mail',
    'to' => getenv('MAIL_TO') ?: 'info@example.com',
    'from_email' => getenv('MAIL_FROM') ?: 'no-reply@example.com',
    'from_name' => 'CoreFrame System',
    'subject_prefix' => '[CoreFrame]',
];
