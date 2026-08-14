<?php

declare(strict_types=1);

namespace App;

final class Config
{
    public function __construct(
        public readonly string $mysqlHost,
        public readonly int $mysqlPort,
        public readonly string $mysqlDatabase,
        public readonly string $mysqlUser,
        public readonly string $mysqlPassword,
        public readonly string $basePath,
    ) {
    }

    public static function fromEnv(string $envPath): self
    {
        $env = [];
        if (is_file($envPath)) {
            foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
                $key = trim($key);
                if ($key === '') {
                    continue;
                }
                $env[$key] = trim($value, " \t\"'");
            }
        }

        $database = $env['MYSQL_DATABASE'] ?? '';
        if ($database === '') {
            throw new \RuntimeException('MYSQL_DATABASE is required in .env');
        }

        return new self(
            mysqlHost: $env['MYSQL_HOST'] ?? '127.0.0.1',
            mysqlPort: (int) ($env['MYSQL_PORT'] ?? '3306'),
            mysqlDatabase: $database,
            mysqlUser: $env['MYSQL_USER'] ?? 'root',
            mysqlPassword: $env['MYSQL_PASSWORD'] ?? '',
            basePath: $env['APP_BASE_PATH'] ?? '',
        );
    }
}
