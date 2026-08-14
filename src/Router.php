<?php

declare(strict_types=1);

namespace App;

use App\Http\NotFoundException;

final class Router
{
    /** @var array<string, list<array{pattern: string, handler: callable}>> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][] = [
            'pattern' => $this->normalize($path),
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $path): mixed
    {
        $path = $this->normalize($path);

        foreach ($this->routes[strtoupper($method)] ?? [] as $route) {
            $params = $this->match($route['pattern'], $path);
            if ($params === null) {
                continue;
            }

            $handler = $route['handler'];

            return $params === [] ? $handler() : $handler($params);
        }

        throw new NotFoundException();
    }

    /** @return array<string, string>|null */
    private function match(string $pattern, string $path): ?array
    {
        if ($pattern === $path) {
            return [];
        }

        $patternParts = explode('/', trim($pattern, '/'));
        $pathParts = explode('/', trim($path, '/'));
        if (count($patternParts) !== count($pathParts)) {
            return null;
        }

        $params = [];
        foreach ($patternParts as $i => $part) {
            if (preg_match('/^\{([a-zA-Z_][a-zA-Z0-9_]*)\}$/', $part, $m) === 1) {
                $params[$m[1]] = $pathParts[$i];
                continue;
            }
            if ($part !== $pathParts[$i]) {
                return null;
            }
        }

        return $params;
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
