<?php

declare(strict_types=1);

namespace App;

interface WipSubTransferRepository
{
    /**
     * @param array<string, string> $filters
     * @return array{items: list<array<string, mixed>>, hasMore: bool}
     */
    public function list(int $limit, int $offset, array $filters): array;

    /** @param list<int|string> $ids */
    public function markSent(array $ids): void;
}
