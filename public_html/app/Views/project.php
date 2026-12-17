<?php
/** @var array{id:int,name:string,slug:string} $creator */
/** @var array{id:int,creator_id:int,name:string,slug:string} $project */
/** @var list<array{id:int,project_id:int,name:string,slug:string}> $albums */
/** @var \App\Support\Media $media */
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Креаторы</a></li>
        <li class="breadcrumb-item"><a href="<?= e(url_path($creator['slug'])) ?>"><?= e($creator['name']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($project['name']) ?></li>
    </ol>
</nav>

<div class="row g-4 mb-4 align-items-start">
    <div class="col-md-4">
        <?php
        $coverUrl = $media->coverUrl($creator, $project);
        $coverAlt = 'Обложка: ' . $project['name'];
        $coverClass = 'cm-cover-lg';
        require __DIR__ . '/partials/cover.php';
        ?>
    </div>
    <div class="col-md-8">
        <h1 class="h2 mb-3"><?= e($project['name']) ?></h1>
        <?php
        $aboutText = $media->aboutText($creator, $project);
        require __DIR__ . '/partials/about.php';
        ?>
    </div>
</div>

<h2 class="h4 mb-3">Альбомы</h2>
<?php if ($albums === []): ?>
    <div class="alert alert-light border">Альбомов пока нет.</div>
<?php else: ?>
    <div class="list-group">
        <?php foreach ($albums as $album): ?>
            <a href="<?= e(url_path($creator['slug'], $project['slug'], $album['slug'])) ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                <img src="<?= e($media->coverUrl($creator, $project, $album)) ?>" alt="" class="cm-thumb rounded">
                <span class="fw-semibold"><?= e($album['name']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
