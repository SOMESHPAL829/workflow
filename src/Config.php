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
        if (is_file($envPath)) {
            foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
                $key = trim($key);
                $value = trim($value, " \t\"'");
                if ($key !== '' && getenv($key) === false) {
                    putenv("{$key}={$value}");
                    $_ENV[$key] = $value;
                }
            }
        }

        $database = getenv('MYSQL_DATABASE') ?: '';
        if ($database === '') {
            throw new \RuntimeException('MYSQL_DATABASE is required in .env');
        }

        return new self(
            mysqlHost: getenv('MYSQL_HOST') ?: '127.0.0.1',
            mysqlPort: (int) (getenv('MYSQL_PORT') ?: '3306'),
            mysqlDatabase: $database,
            mysqlUser: getenv('MYSQL_USER') ?: 'root',
            mysqlPassword: getenv('MYSQL_PASSWORD') !== false ? (string) getenv('MYSQL_PASSWORD') : '',
            basePath: getenv('APP_BASE_PATH') !== false ? (string) getenv('APP_BASE_PATH') : '',
        );
    }
}
