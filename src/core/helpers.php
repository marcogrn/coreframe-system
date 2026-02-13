<?php

declare(strict_types=1);

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_path(string $path = ''): string
{
    return rtrim(COREFRAME_ROOT . '/' . ltrim($path, '/'), '/');
}

function normalize_url_path(string $path): string
{
    $trimmed = trim($path);
    if ($trimmed === '' || $trimmed === '/') {
        return '';
    }

    return '/' . trim($trimmed, '/');
}

function app_base_path(array $appConfig): string
{
    // Priorita a base_path esplicito; fallback al path di base_url.
    $basePath = normalize_url_path((string) ($appConfig['base_path'] ?? ''));

    if ($basePath !== '') {
        return $basePath;
    }

    $baseUrl = (string) ($appConfig['base_url'] ?? '');
    $pathFromBaseUrl = parse_url($baseUrl, PHP_URL_PATH);
    return normalize_url_path(is_string($pathFromBaseUrl) ? $pathFromBaseUrl : '');
}

function app_path(array $appConfig, string $path = '/'): string
{
    if (preg_match('#^(?:https?:)?//#i', $path) === 1) {
        return $path;
    }

    $suffix = '';
    $splitPos = strcspn($path, '?#');
    if ($splitPos < strlen($path)) {
        $suffix = substr($path, $splitPos);
        $path = substr($path, 0, $splitPos);
    }

    $normalizedPath = '/' . ltrim($path, '/');
    if ($normalizedPath !== '/') {
        $normalizedPath = rtrim($normalizedPath, '/');
    }

    $basePath = app_base_path($appConfig);

    if ($basePath === '') {
        return $normalizedPath . $suffix;
    }

    if ($normalizedPath === $basePath || str_starts_with($normalizedPath, $basePath . '/')) {
        return $normalizedPath . $suffix;
    }

    return $basePath . $normalizedPath . $suffix;
}

function app_url(array $appConfig, string $path = '/'): string
{
    $baseUrl = rtrim((string) ($appConfig['base_url'] ?? ''), '/');

    if ($baseUrl === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $baseUrl = $scheme . '://' . $host;
    }

    $parts = parse_url($baseUrl);
    if (!is_array($parts) || !isset($parts['host'])) {
        return $baseUrl . app_path($appConfig, $path);
    }

    $scheme = (string) ($parts['scheme'] ?? 'https');
    $host = (string) $parts['host'];
    $port = isset($parts['port']) ? ':' . (int) $parts['port'] : '';
    $userInfo = '';
    if (isset($parts['user'])) {
        $userInfo = (string) $parts['user'];
        if (isset($parts['pass'])) {
            $userInfo .= ':' . (string) $parts['pass'];
        }
        $userInfo .= '@';
    }

    $origin = $scheme . '://' . $userInfo . $host . $port;
    $baseUrlPath = normalize_url_path((string) ($parts['path'] ?? ''));
    $fullPath = app_path($appConfig, $path);

    if ($baseUrlPath !== '' && ($fullPath === $baseUrlPath || str_starts_with($fullPath, $baseUrlPath . '/'))) {
        $fullPath = substr($fullPath, strlen($baseUrlPath));
        if ($fullPath === '' || $fullPath === false) {
            $fullPath = '/';
        }
    }

    return rtrim($origin, '/') . $fullPath;
}

function redirect(string $path, int $status = 303): never
{
    header('Location: ' . $path, true, $status);
    exit;
}

function set_flash(string $key, mixed $value): void
{
    $_SESSION['_flash'][$key] = $value;
}

function get_flash(string $key, mixed $default = null): mixed
{
    if (!isset($_SESSION['_flash'][$key])) {
        return $default;
    }

    $value = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);

    return $value;
}

function clear_flash_namespace(string $prefix): void
{
    if (!isset($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
        return;
    }

    foreach (array_keys($_SESSION['_flash']) as $key) {
        if (str_starts_with((string) $key, $prefix)) {
            unset($_SESSION['_flash'][$key]);
        }
    }
}
