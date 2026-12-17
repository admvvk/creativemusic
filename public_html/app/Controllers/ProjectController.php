<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\AlbumRepository;
use App\Repositories\CreatorRepository;
use App\Repositories\ProjectRepository;
use App\Support\Media;

final class ProjectController extends AbstractController
{
    public function __construct(
        private readonly CreatorRepository $creators,
        private readonly ProjectRepository $projects,
        private readonly AlbumRepository $albums,
        Media $media
    ) {
        parent::__construct($media);
    }

    public function show(string $creatorSlug, string $projectSlug): void
    {
        $creator = $this->creators->findBySlug($creatorSlug);
        if ($creator === null) {
            $this->notFound();
            return;
        }

        $project = $this->projects->findBySlug((int) $creator['id'], $projectSlug);
        if ($project === null) {
            $this->notFound();
            return;
        }

        $this->render('project', [
            'creator' => $creator,
            'project' => $project,
            'albums' => $this->albums->findByProjectId((int) $project['id']),
        ], $project['name']);
    }
}
