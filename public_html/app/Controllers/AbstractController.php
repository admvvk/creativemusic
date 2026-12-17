<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Media;
use Flight;

abstract class AbstractController
{
    public function __construct(protected readonly Media $media)
    {
    }

    protected function render(string $view, array $data, string $title): void
    {
        $data['pageTitle'] = $title;
        $data['media'] = $this->media;

        Flight::render($view, $data, 'content');
        Flight::render('layout', ['pageTitle' => $title]);
    }

    protected function notFound(): void
    {
        Flight::notFound();
    }
}
