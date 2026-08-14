<?php

declare(strict_types=1);

namespace App;

final class HealthController
{
    public function __construct(private readonly DatabasePing $database)
    {
    }

    /** @return array{status: string, timestamp: string, php: string, database: string} */
    public function show(): array
    {
        $ok = $this->database->ping();

        return [
            'status' => $ok ? 'ok' : 'error',
            'timestamp' => (new \DateTimeImmutable('now', new \DateTimeZone('UTC')))->format(\DateTimeInterface::ATOM),
            'php' => PHP_VERSION,
            'database' => $ok ? 'ok' : 'unavailable',
        ];
    }
}
