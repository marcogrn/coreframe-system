<?php

declare(strict_types=1);

final class Router
{
    /** @var array<int, array<string, mixed>> */
    private array $routes = [];
    private string $basePath;

    public function __construct(string $basePath = '')
    {
        $normalized = '/' . trim($basePath, '/');
        $this->basePath = ($normalized === '/') ? '' : $normalized;
    }

    public function add(array $route): void
    {
        $this->routes[] = $route;
    }

    public function match(string $method, string $uri): ?array
    {
        $normalizedMethod = strtoupper($method);
        $normalizedPath = $this->normalizePath($uri);

        if ($normalizedMethod === 'HEAD') {
            $normalizedMethod = 'GET';
        }

        foreach ($this->routes as $route) {
            $routeMethod = strtoupper((string) ($route['method'] ?? 'GET'));
            $routePath = $this->normalizePath((string) ($route['path'] ?? '/'));

            if ($routeMethod === $normalizedMethod && $routePath === $normalizedPath) {
                return $route;
            }
        }

        return null;
    }

    private function normalizePath(string $uri): string
    {
        $path = (string) parse_url($uri, PHP_URL_PATH);
        $path = '/' . ltrim($path, '/');
        $path = rawurldecode($path);

        if ($this->basePath !== '') {
            if ($path === $this->basePath) {
                $path = '/';
            } elseif (str_starts_with($path, $this->basePath . '/')) {
                $path = substr($path, strlen($this->basePath));
                $path = '/' . ltrim((string) $path, '/');
            }
        }

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return $path;
    }
}
