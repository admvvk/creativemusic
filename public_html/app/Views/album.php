<?php
/** @var array{id:int,name:string,slug:string} $creator */
/** @var array{id:int,creator_id:int,name:string,slug:string} $project */
/** @var array{id:int,project_id:int,name:string,slug:string} $album */
/** @var list<array{id:int,album_id:int,title:string,slug:string,position:int}> $tracks */
/** @var \App\Support\Media $media */
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Креаторы</a></li>
        <li class="breadcrumb-item"><a href="<?= e(url_path($creator['slug'])) ?>"><?= e($creator['name']) ?></a></li>
        <li class="breadcrumb-item">
            <a href="<?= e(url_path($creator['slug'], $project['slug'])) ?>"><?= e($project['name']) ?></a>
        </li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($album['name']) ?></li>
    </ol>
</nav>

<div class="row g-4 mb-4 align-items-start">
    <div class="col-md-4">
        <?php
        $coverUrl = $media->coverUrl($creator, $project, $album);
        $coverAlt = 'Обложка: ' . $album['name'];
        $coverClass = 'cm-cover-lg';
        require __DIR__ . '/partials/cover.php';
        ?>
    </div>
    <div class="col-md-8">
        <h1 class="h2 mb-3"><?= e($album['name']) ?></h1>
        <?php
        $aboutText = $media->aboutText($creator, $project, $album);
        require __DIR__ . '/partials/about.php';
        ?>
    </div>
</div>

<h2 class="h4 mb-3">Треки</h2>

<?php if ($tracks === []): ?>
    <div class="alert alert-light border">В альбоме пока нет треков.</div>
<?php else: ?>
    <div class="card cm-player mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" id="player-toggle" class="btn btn-primary" disabled>Старт</button>
                <button type="button" id="player-stop" class="btn btn-outline-secondary" disabled>Стоп</button>
                <span id="player-status" class="text-body-secondary ms-2">Выберите трек</span>
            </div>
            <audio id="audio-player" preload="none"></audio>
        </div>
    </div>

    <div class="list-group">
        <?php foreach ($tracks as $index => $track): ?>
            <?php $trackUrl = $media->trackUrl($creator, $project, $album, $track); ?>
            <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>
                    <span class="text-body-secondary me-2"><?= $index + 1 ?>.</span>
                    <?= e($track['title']) ?>
                </span>
                <?php if ($trackUrl !== null): ?>
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-primary js-track-play"
                        data-src="<?= e($trackUrl) ?>"
                        data-title="<?= e($track['title']) ?>"
                    >Слушать</button>
                <?php else: ?>
                    <span class="badge text-bg-secondary">Файл не найден</span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
