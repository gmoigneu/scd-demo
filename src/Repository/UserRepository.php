<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

/**
 * Stands in for a Shopware EntityRepository / Doctrine DBAL connection.
 * Plain PDO so the demo runs with zero framework boot.
 */
final class UserRepository
{
    public function __construct(private PDO $connection)
    {
    }

    /**
     * @return list<array{id: int, status: string}>
     */
    public function fetchByStatus(string $status): array
    {
        $stmt = $this->connection->prepare('SELECT id, status FROM users WHERE status = :s');
        $stmt->execute(['s' => $status]);

        /** @var list<array{id: int, status: string}> */
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function activeCount(): int
    {
        $stmt = $this->connection->query("SELECT COUNT(*) FROM users WHERE status = 'active'");

        return $stmt === false ? 0 : (int) $stmt->fetchColumn();
    }
}
