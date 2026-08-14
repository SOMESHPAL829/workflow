<?php

declare(strict_types=1);

namespace App;

final class RequestPath
{
    public static function fromUri(string $uriPath, string $basePath): string
    {
        $path = '/' . trim($uriPath, '/');
        $path = $path === '/' ? '/' : rtrim($path, '/');

        $base = trim($basePath, '/');
        if ($base === '') {
            return $path;
        }

        $base = '/' . $base;
        if ($path === $base) {
            return '/';
        }

        if (str_starts_with($path, $base . '/')) {
            $rest = substr($path, strlen($base));

            return $rest === '' ? '/' : $rest;
        }

        return $path;
    }
}
