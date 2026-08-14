<?php

declare(strict_types=1);

namespace App;

use App\Http\NotFoundException;

final class Router
{
    /** @var array<string, array<string, callable>> */
    private array $routes = [];

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function dispatch(string $method, string $path): mixed
    {
        $path = $this->normalize($path);
        $handler = $this->routes[strtoupper($method)][$path] ?? null;

        if ($handler === null) {
            throw new NotFoundException();
        }

        return $handler();
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
