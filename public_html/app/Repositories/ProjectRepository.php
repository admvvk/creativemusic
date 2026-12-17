<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class ProjectRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findByCreatorId(int $creatorId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, creator_id, name, slug FROM projects WHERE creator_id = :creator_id ORDER BY name ASC, id ASC'
        );
        $stmt->execute(['creator_id' => $creatorId]);

        return $stmt->fetchAll();
    }

    public function findBySlug(int $creatorId, string $slug): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, creator_id, name, slug FROM projects WHERE creator_id = :creator_id AND slug = :slug LIMIT 1'
        );
        $stmt->execute([
            'creator_id' => $creatorId,
            'slug' => $slug,
        ]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }
}
