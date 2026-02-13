<?php

declare(strict_types=1);

function start_secure_session(array $securityConfig): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $sessionName = (string) ($securityConfig['session_name'] ?? 'coreframe_session');
    session_name($sessionName);

    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_start();
}

function csrf_token(string $formKey, int $ttl): string
{
    $token = bin2hex(random_bytes(32));
    $_SESSION['_csrf'][$formKey] = [
        'token' => $token,
        'expires_at' => time() + $ttl,
    ];

    return $token;
}

function csrf_validate(string $formKey, ?string $token): bool
{
    if (!isset($_SESSION['_csrf'][$formKey]) || $token === null) {
        return false;
    }

    $stored = $_SESSION['_csrf'][$formKey];

    if (!is_array($stored) || !isset($stored['token'], $stored['expires_at'])) {
        return false;
    }

    if ((int) $stored['expires_at'] < time()) {
        unset($_SESSION['_csrf'][$formKey]);
        return false;
    }

    $valid = hash_equals((string) $stored['token'], $token);

    // Token monouso per ridurre il rischio di replay.
    unset($_SESSION['_csrf'][$formKey]);

    return $valid;
}

function sanitize_header_value(string $value): string
{
    return trim(str_replace(["\r", "\n"], '', $value));
}

function sanitize_text(string $value, int $maxLength = 120): string
{
    $value = trim($value);
    $value = preg_replace('/\s+/u', ' ', $value) ?? $value;
    $value = strip_tags($value);

    return mb_substr($value, 0, $maxLength);
}

function sanitize_email(string $value): string
{
    $email = trim($value);

    if (preg_match('/[\r\n]/', $email) === 1) {
        return '';
    }

    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';
}

function sanitize_message(string $value, int $maxLength = 2000): string
{
    $value = trim($value);
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = strip_tags($value);

    return mb_substr($value, 0, $maxLength);
}

function is_rate_limited(string $key, int $seconds): bool
{
    $last = (int) ($_SESSION['_rate_limit'][$key]['last'] ?? 0);
    if ($last === 0) {
        return false;
    }

    return (time() - $last) < $seconds;
}

function mark_rate_limit_hit(string $key): void
{
    $_SESSION['_rate_limit'][$key]['last'] = time();
}

function verify_recaptcha(?string $token, array $recaptchaConfig): bool
{
    if (!($recaptchaConfig['enabled'] ?? false)) {
        return true;
    }

    $secret = (string) ($recaptchaConfig['secret_key'] ?? '');
    $verifyUrl = (string) ($recaptchaConfig['verify_url'] ?? 'https://www.google.com/recaptcha/api/siteverify');

    if ($secret === '' || $token === null || $token === '') {
        return false;
    }

    $postData = http_build_query([
        'secret' => $secret,
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ]);

    $responseBody = '';

    if (function_exists('curl_init')) {
        $ch = curl_init($verifyUrl);
        if ($ch === false) {
            return false;
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postData,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => (int) ($recaptchaConfig['timeout'] ?? 4),
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        $result = curl_exec($ch);
        curl_close($ch);

        if (!is_string($result)) {
            return false;
        }

        $responseBody = $result;
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $postData,
                'timeout' => (int) ($recaptchaConfig['timeout'] ?? 4),
            ],
        ]);

        $result = @file_get_contents($verifyUrl, false, $context);
        if (!is_string($result)) {
            return false;
        }

        $responseBody = $result;
    }

    $decoded = json_decode($responseBody, true);

    if (!is_array($decoded) || !($decoded['success'] ?? false)) {
        return false;
    }

    if (($recaptchaConfig['version'] ?? 'v2') === 'v3') {
        $score = (float) ($decoded['score'] ?? 0);
        $minScore = (float) ($recaptchaConfig['min_score'] ?? 0.5);
        $expectedAction = (string) ($recaptchaConfig['action'] ?? 'contact_form');
        $action = (string) ($decoded['action'] ?? '');

        if ($action !== $expectedAction || $score < $minScore) {
            return false;
        }
    }

    return true;
}

function validate_contact_payload(array $post, array $appConfig, array $recaptchaConfig): array
{
    $errors = [];

    $name = sanitize_text((string) ($post['name'] ?? ''), 120);
    $email = sanitize_email((string) ($post['email'] ?? ''));
    $message = sanitize_message((string) ($post['message'] ?? ''), 2000);
    $privacy = isset($post['privacy']) ? '1' : '0';

    if (!csrf_validate('contact_form', $post['csrf_token'] ?? null)) {
        $errors['general'] = 'Sessione non valida. Ricarica la pagina e riprova.';
    }

    if (trim((string) ($post['company_website'] ?? '')) !== '') {
        $errors['general'] = 'Richiesta non valida.';
    }

    $rateSeconds = (int) ($appConfig['security']['rate_limit_seconds'] ?? 20);
    if (is_rate_limited('contact_form', $rateSeconds)) {
        $errors['general'] = 'Hai inviato una richiesta da poco. Attendi qualche secondo e riprova.';
    }

    if (mb_strlen($name) < 2) {
        $errors['name'] = 'Inserisci un nome valido (almeno 2 caratteri).';
    }

    if ($email === '') {
        $errors['email'] = 'Inserisci un indirizzo email valido.';
    }

    if (mb_strlen($message) < 10) {
        $errors['message'] = 'Il messaggio deve contenere almeno 10 caratteri.';
    }

    if ($privacy !== '1') {
        $errors['privacy'] = 'Devi accettare la privacy policy per continuare.';
    }

    if (!verify_recaptcha($post['g-recaptcha-response'] ?? null, $recaptchaConfig)) {
        $errors['recaptcha'] = 'Verifica reCAPTCHA non valida. Riprova.';
    }

    return [
        'ok' => count($errors) === 0,
        'errors' => $errors,
        'clean' => [
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'privacy' => $privacy,
        ],
    ];
}
