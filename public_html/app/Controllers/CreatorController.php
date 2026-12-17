<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CreatorRepository;
use App\Repositories\ProjectRepository;
use App\Support\Media;

final class CreatorController extends AbstractController
{
    public function __construct(
        private readonly CreatorRepository $creators,
        private readonly ProjectRepository $projects,
        Media $media
    ) {
        parent::__construct($media);
    }

    public function show(string $creatorSlug): void
    {
        $creator = $this->creators->findBySlug($creatorSlug);
        if ($creator === null) {
            $this->notFound();
            return;
        }

        $this->render('creator', [
            'creator' => $creator,
            'projects' => $this->projects->findByCreatorId((int) $creator['id']),
        ], $creator['name']);
    }
}
