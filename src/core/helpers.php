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

function app_url(array $appConfig, string $path = '/'): string
{
    $baseUrl = rtrim((string) ($appConfig['base_url'] ?? ''), '/');

    if ($baseUrl === '') {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $baseUrl = $scheme . '://' . $host;
    }

    return $baseUrl . '/' . ltrim($path, '/');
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
