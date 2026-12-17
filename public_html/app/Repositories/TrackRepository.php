<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class TrackRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findByAlbumId(int $albumId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, album_id, title, slug, position FROM tracks WHERE album_id = :album_id ORDER BY position ASC, id ASC'
        );
        $stmt->execute(['album_id' => $albumId]);

        return $stmt->fetchAll();
    }
}
