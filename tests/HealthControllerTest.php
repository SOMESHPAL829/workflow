<?php

declare(strict_types=1);

namespace Tests;

use App\DatabasePing;
use App\HealthController;
use PHPUnit\Framework\TestCase;

final class HealthControllerTest extends TestCase
{
    public function testOkWhenDatabasePings(): void
    {
        $database = $this->createMock(DatabasePing::class);
        $database->method('ping')->willReturn(true);

        $payload = (new HealthController($database))->show();

        self::assertSame('ok', $payload['status']);
        self::assertSame('ok', $payload['database']);
        self::assertArrayHasKey('timestamp', $payload);
        self::assertArrayHasKey('php', $payload);
        self::assertSame(PHP_VERSION, $payload['php']);
    }

    public function testErrorWhenDatabaseUnavailable(): void
    {
        $database = $this->createMock(DatabasePing::class);
        $database->method('ping')->willReturn(false);

        $payload = (new HealthController($database))->show();

        self::assertSame('error', $payload['status']);
        self::assertSame('unavailable', $payload['database']);
    }
}
