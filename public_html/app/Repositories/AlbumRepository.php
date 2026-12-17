<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class AlbumRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findByProjectId(int $projectId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, project_id, name, slug FROM albums WHERE project_id = :project_id ORDER BY name ASC, id ASC'
        );
        $stmt->execute(['project_id' => $projectId]);

        return $stmt->fetchAll();
    }

    public function findBySlug(int $projectId, string $slug): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, project_id, name, slug FROM albums WHERE project_id = :project_id AND slug = :slug LIMIT 1'
        );
        $stmt->execute([
            'project_id' => $projectId,
            'slug' => $slug,
        ]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }
}
