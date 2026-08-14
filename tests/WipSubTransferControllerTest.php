<?php

declare(strict_types=1);

namespace Tests;

use App\WipSubTransferController;
use App\WipSubTransferRepository;
use PHPUnit\Framework\TestCase;

final class WipSubTransferControllerTest extends TestCase
{
    public function testIndexUsesDefaultLimitAndOffsetAndMarksSent(): void
    {
        $rows = [
            ['id' => 10, 'sendToOracle' => 0],
            ['id' => 11, 'sendToOracle' => 0],
        ];

        $repository = $this->createMock(WipSubTransferRepository::class);
        $repository->expects(self::once())
            ->method('list')
            ->with(25, 0, [])
            ->willReturn(['items' => $rows, 'hasMore' => false]);
        $repository->expects(self::once())
            ->method('markSent')
            ->with([10, 11]);

        $payload = (new WipSubTransferController($repository))->index([]);

        self::assertSame($rows, $payload['items']);
        self::assertFalse($payload['hasMore']);
        self::assertSame(25, $payload['limit']);
        self::assertSame(0, $payload['offset']);
        self::assertSame(2, $payload['count']);
    }

    public function testIndexDoesNotMarkWhenEmpty(): void
    {
        $repository = $this->createMock(WipSubTransferRepository::class);
        $repository->method('list')->willReturn(['items' => [], 'hasMore' => false]);
        $repository->expects(self::never())->method('markSent');

        $payload = (new WipSubTransferController($repository))->index([]);

        self::assertSame(0, $payload['count']);
    }

    public function testIndexPassesLimitOffsetAndFilters(): void
    {
        $repository = $this->createMock(WipSubTransferRepository::class);
        $repository->expects(self::once())
            ->method('list')
            ->with(10, 20, ['item_code' => 'ABC', 'status' => '0'])
            ->willReturn(['items' => [['id' => 2]], 'hasMore' => true]);
        $repository->expects(self::once())
            ->method('markSent')
            ->with([2]);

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
}
