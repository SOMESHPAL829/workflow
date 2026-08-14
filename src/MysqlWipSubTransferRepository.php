<?php

declare(strict_types=1);

namespace App;

final class MysqlWipSubTransferRepository implements WipSubTransferRepository
{
    private const COLUMNS = [
        'id',
        'organizationid',
        'boxid',
        'item_code',
        'transactionquantity',
        'uom',
        'from_subinventory_code',
        'to_subinventory_code',
        'status',
        'get_date',
        'sendToOracle',
    ];

    public function __construct(private readonly \PDO $pdo)
    {
    }

    public function list(int $limit, int $offset, array $filters): array
    {
        $where = [
            '`sendToOracle` = 0',
            '`get_date` >= DATE_SUB(NOW(), INTERVAL 3 DAY)',
        ];
        $params = [];

        foreach ($filters as $field => $value) {
            if (!in_array($field, self::COLUMNS, true) || $field === 'sendToOracle') {
                continue;
            }
            $where[] = "`{$field}` = :{$field}";
            $params[$field] = $value;
        }

        $sql = 'SELECT `' . implode('`, `', self::COLUMNS) . '` FROM `wip_sub_transfer`'
            . ' WHERE ' . implode(' AND ', $where)
            . ' ORDER BY `id` ASC LIMIT :fetch_limit OFFSET :offset';

        $statement = $this->pdo->prepare($sql);
        foreach ($params as $name => $value) {
            $statement->bindValue(':' . $name, $value);
        }
        $statement->bindValue(':fetch_limit', $limit + 1, \PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $statement->execute();

        $rows = $statement->fetchAll();
        $hasMore = count($rows) > $limit;
        if ($hasMore) {
            array_pop($rows);
        }

        return [
            'items' => $rows,
            'hasMore' => $hasMore,
        ];
    }

    public function markSent(array $ids): void
    {
        if ($ids === []) {
            return;
        }

        $placeholders = [];
        $params = [];
        foreach (array_values($ids) as $i => $id) {
            $key = 'id' . $i;
            $placeholders[] = ':' . $key;
            $params[$key] = $id;
        }

        $sql = 'UPDATE `wip_sub_transfer` SET `sendToOracle` = 1'
            . ' WHERE `id` IN (' . implode(', ', $placeholders) . ') AND `sendToOracle` = 0';

        $statement = $this->pdo->prepare($sql);
        foreach ($params as $name => $value) {
            $statement->bindValue(':' . $name, $value);
        }
        $statement->execute();
    }
}
