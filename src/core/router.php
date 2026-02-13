<?php

declare(strict_types=1);

final class Router
{
    /** @var array<int, array<string, mixed>> */
    private array $routes = [];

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

        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        return rawurldecode($path);
    }
}
