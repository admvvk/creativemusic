<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\AlbumRepository;
use App\Repositories\CreatorRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\TrackRepository;
use App\Support\Media;

final class AlbumController extends AbstractController
{
    public function __construct(
        private readonly CreatorRepository $creators,
        private readonly ProjectRepository $projects,
        private readonly AlbumRepository $albums,
        private readonly TrackRepository $tracks,
        Media $media
    ) {
        parent::__construct($media);
    }

    public function show(string $creatorSlug, string $projectSlug, string $albumSlug): void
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

        $album = $this->albums->findBySlug((int) $project['id'], $albumSlug);
        if ($album === null) {
            $this->notFound();
            return;
        }

        $this->render('album', [
            'creator' => $creator,
            'project' => $project,
            'album' => $album,
            'tracks' => $this->tracks->findByAlbumId((int) $album['id']),
        ], $album['name']);
    }
}
