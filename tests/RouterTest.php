<?php

declare(strict_types=1);

namespace Tests;

use App\Router;
use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    public function testDispatchesMatchingRoute(): void
    {
        $router = new Router();
        $router->get('/health', static fn (): array => ['ok' => true]);

        $result = $router->dispatch('GET', '/health');

        self::assertSame(['ok' => true], $result);
    }

    public function testUnknownRouteThrowsNotFound(): void
    {
        $router = new Router();

        $this->expectException(\App\Http\NotFoundException::class);

        $router->dispatch('GET', '/missing');
    }

    public function testMethodMismatchThrowsNotFound(): void
    {
        $router = new Router();
        $router->get('/health', static fn (): array => ['ok' => true]);

        $this->expectException(\App\Http\NotFoundException::class);

        $router->dispatch('POST', '/health');
    }

    public function testDispatchesPathParameter(): void
    {
        $router = new Router();
        $router->get('/wip-sub-transfers/{id}', static fn (array $params): array => $params);

        $result = $router->dispatch('GET', '/wip-sub-transfers/42');

        self::assertSame(['id' => '42'], $result);
    }
}
