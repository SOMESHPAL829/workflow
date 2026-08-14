<?php

declare(strict_types=1);

namespace App;

final class Database implements DatabasePing
{
    public function __construct(private readonly \PDO $pdo)
    {
    }

    public static function fromConfig(Config $config): self
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $config->mysqlHost,
            $config->mysqlPort,
            $config->mysqlDatabase,
        );

        $pdo = new \PDO($dsn, $config->mysqlUser, $config->mysqlPassword, [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        ]);

        return new self($pdo);
    }

    public function pdo(): \PDO
    {
        return $this->pdo;
    }

    public function ping(): bool
    {
        try {
            $this->pdo->query('SELECT 1');

            return true;
        } catch (\PDOException) {
            return false;
        }
    }
}
