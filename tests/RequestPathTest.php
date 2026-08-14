<?php

declare(strict_types=1);

namespace Tests;

use App\RequestPath;
use PHPUnit\Framework\TestCase;

final class RequestPathTest extends TestCase
{
    public function testStripsBasePath(): void
    {
        self::assertSame('/health', RequestPath::fromUri('/workflow/health', '/workflow'));
        self::assertSame('/wip-sub-transfers/42', RequestPath::fromUri('/workflow/wip-sub-transfers/42', '/workflow'));
        self::assertSame('/', RequestPath::fromUri('/workflow', '/workflow'));
        self::assertSame('/', RequestPath::fromUri('/workflow/', '/workflow'));
    }

    public function testLeavesPathWhenBaseEmpty(): void
    {
        self::assertSame('/health', RequestPath::fromUri('/health', ''));
        self::assertSame('/health', RequestPath::fromUri('/health', '/'));
    }
}
