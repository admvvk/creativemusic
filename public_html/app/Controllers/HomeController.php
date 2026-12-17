<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\CreatorRepository;
use App\Support\Media;

final class HomeController extends AbstractController
{
    public function __construct(
        private readonly CreatorRepository $creators,
        Media $media
    ) {
        parent::__construct($media);
    }

    public function index(): void
    {
        $this->render('home', [
            'creators' => $this->creators->all(),
        ], 'CreativeMusic.fun');
    }
}
