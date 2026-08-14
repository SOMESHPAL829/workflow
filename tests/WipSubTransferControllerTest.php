<?php

declare(strict_types=1);

namespace Tests;

use App\WipSubTransferController;
use App\WipSubTransferRepository;
use PHPUnit\Framework\TestCase;

final class WipSubTransferControllerTest extends TestCase
{
    public function testIndexUsesDefaultLimitAndOffset(): void
    {
        $rows = array_fill(0, 22, ['id' => 1]);

        $repository = $this->createMock(WipSubTransferRepository::class);
        $repository->expects(self::once())
            ->method('list')
            ->with(25, 0, [])
            ->willReturn(['items' => $rows, 'hasMore' => false]);

        $payload = (new WipSubTransferController($repository))->index([]);

        self::assertSame($rows, $payload['items']);
        self::assertFalse($payload['hasMore']);
        self::assertSame(25, $payload['limit']);
        self::assertSame(0, $payload['offset']);
        self::assertSame(22, $payload['count']);
    }

    public function testIndexPassesLimitOffsetAndFilters(): void
    {
        $repository = $this->createMock(WipSubTransferRepository::class);
        $repository->expects(self::once())
            ->method('list')
            ->with(10, 20, ['item_code' => 'ABC', 'status' => '0'])
            ->willReturn(['items' => [['id' => 2]], 'hasMore' => true]);

        $payload = (new WipSubTransferController($repository))->index([
            'limit' => '10',
            'offset' => '20',
            'item_code' => 'ABC',
            'status' => '0',
        ]);

        self::assertTrue($payload['hasMore']);
        self::assertSame(10, $payload['limit']);
        self::assertSame(20, $payload['offset']);
        self::assertSame(1, $payload['count']);
    }

    public function testIndexFiltersById(): void
    {
        $repository = $this->createMock(WipSubTransferRepository::class);
        $repository->expects(self::once())
            ->method('list')
            ->with(25, 0, ['id' => '42'])
            ->willReturn(['items' => [['id' => 42]], 'hasMore' => false]);

        $payload = (new WipSubTransferController($repository))->index(['id' => '42']);

        self::assertSame([['id' => 42]], $payload['items']);
        self::assertSame(1, $payload['count']);
    }
}
