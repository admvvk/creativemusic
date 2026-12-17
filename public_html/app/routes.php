<?php

declare(strict_types=1);

use App\Controllers\AlbumController;
use App\Controllers\CreatorController;
use App\Controllers\HomeController;
use App\Controllers\ProjectController;
use App\Database;
use App\Repositories\AlbumRepository;
use App\Repositories\CreatorRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\TrackRepository;
use App\Support\Media;

$config = Flight::get('config');
$pdo = Database::connect($config['db']);

$media = new Media(dirname(__DIR__) . '/media', '/media');

$creatorRepository = new CreatorRepository($pdo);
$projectRepository = new ProjectRepository($pdo);
$albumRepository = new AlbumRepository($pdo);
$trackRepository = new TrackRepository($pdo);

$homeController = new HomeController($creatorRepository, $media);
$creatorController = new CreatorController($creatorRepository, $projectRepository, $media);
$projectController = new ProjectController(
    $creatorRepository,
    $projectRepository,
    $albumRepository,
    $media
);
$albumController = new AlbumController(
    $creatorRepository,
    $projectRepository,
    $albumRepository,
    $trackRepository,
    $media
);

Flight::route('GET /', static function () use ($homeController): void {
    $homeController->index();
});

Flight::route('GET /@creator:[a-z0-9-]+', static function (string $creator) use ($creatorController): void {
    $creatorController->show($creator);
});

Flight::route(
    'GET /@creator:[a-z0-9-]+/@project:[a-z0-9-]+',
    static function (string $creator, string $project) use ($projectController): void {
        $projectController->show($creator, $project);
    }
);

Flight::route(
    'GET /@creator:[a-z0-9-]+/@project:[a-z0-9-]+/@album:[a-z0-9-]+',
    static function (string $creator, string $project, string $album) use ($albumController): void {
        $albumController->show($creator, $project, $album);
    }
);
