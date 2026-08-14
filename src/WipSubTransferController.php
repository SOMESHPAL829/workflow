<?php

declare(strict_types=1);

namespace App;

final class WipSubTransferController
{
    private const DEFAULT_LIMIT = 25;
    private const MAX_LIMIT = 500;
    private const FILTERS = [
        'id',
        'organizationid',
        'boxid',
        'item_code',
        'uom',
        'from_subinventory_code',
        'to_subinventory_code',
        'status',
    ];

    public function __construct(private readonly WipSubTransferRepository $repository)
    {
    }

    /** @param array<string, mixed> $query */
    public function index(array $query): array
    {
        $limit = $this->intParam($query['limit'] ?? null, self::DEFAULT_LIMIT, 1, self::MAX_LIMIT);
        $offset = $this->intParam($query['offset'] ?? null, 0, 0, 1_000_000_000);
        $filters = [];

        foreach (self::FILTERS as $field) {
            if (!isset($query[$field]) || $query[$field] === '') {
                continue;
            }
            $filters[$field] = (string) $query[$field];
        }

        $page = $this->repository->list($limit, $offset, $filters);
        $items = $page['items'];
        $ids = [];
        foreach ($items as $row) {
            if (isset($row['id'])) {
                $ids[] = $row['id'];
            }
        }
        if ($ids !== []) {
            $this->repository->markSent($ids);
        }

        return [
            'items' => $items,
            'hasMore' => $page['hasMore'],
            'limit' => $limit,
            'offset' => $offset,
            'count' => count($items),
        ];
    }

    private function intParam(mixed $value, int $default, int $min, int $max): int
    {
        if ($value === null || $value === '') {
            return $default;
        }

        $n = filter_var($value, FILTER_VALIDATE_INT);
        if ($n === false) {
            return $default;
        }

        return max($min, min($max, $n));
    }
}
