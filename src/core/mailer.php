<?php

declare(strict_types=1);

function send_contact_mail(array $payload, array $appConfig, array $mailConfig): bool
{
    $to = sanitize_email((string) ($mailConfig['to'] ?? ''));
    $fromEmail = sanitize_email((string) ($mailConfig['from_email'] ?? ''));
    $fromName = sanitize_header_value((string) ($mailConfig['from_name'] ?? 'CoreFrame System'));
    $subjectPrefix = sanitize_header_value((string) ($mailConfig['subject_prefix'] ?? '[CoreFrame]'));

    if ($to === '' || $fromEmail === '') {
        return false;
    }

    $subject = $subjectPrefix . ' Nuova richiesta informazioni';

    $bodyLines = [
        'Nuova richiesta dal sito ' . ($appConfig['site_name'] ?? 'CoreFrame System'),
        '',
        'Nome: ' . $payload['name'],
        'Email: ' . $payload['email'],
        'Messaggio:',
        $payload['message'],
        '',
        'IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'N/D'),
        'User-Agent: ' . ($_SERVER['HTTP_USER_AGENT'] ?? 'N/D'),
        'Data: ' . date('c'),
    ];

    $body = implode("\n", $bodyLines);

    $headers = [
        'From: ' . $fromName . ' <' . $fromEmail . '>',
        'Reply-To: ' . $payload['email'],
        'Content-Type: text/plain; charset=UTF-8',
        'MIME-Version: 1.0',
        'X-Mailer: PHP/' . PHP_VERSION,
    ];

    return mail($to, $subject, $body, implode("\r\n", $headers));
}
