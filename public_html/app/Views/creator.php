<?php
/** @var array{id:int,name:string,slug:string} $creator */
/** @var list<array{id:int,creator_id:int,name:string,slug:string}> $projects */
/** @var \App\Support\Media $media */
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/">Креаторы</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($creator['name']) ?></li>
    </ol>
</nav>

<div class="row g-4 mb-4 align-items-start">
    <div class="col-md-4">
        <?php
        $coverUrl = $media->coverUrl($creator);
        $coverAlt = 'Обложка: ' . $creator['name'];
        $coverClass = 'cm-cover-lg';
        require __DIR__ . '/partials/cover.php';
        ?>
    </div>
    <div class="col-md-8">
        <h1 class="h2 mb-3"><?= e($creator['name']) ?></h1>
        <?php
        $aboutText = $media->aboutText($creator);
        require __DIR__ . '/partials/about.php';
        ?>
    </div>
</div>

<h2 class="h4 mb-3">Проекты</h2>
<?php if ($projects === []): ?>
    <div class="alert alert-light border">Проектов пока нет.</div>
<?php else: ?>
    <div class="list-group">
        <?php foreach ($projects as $project): ?>
            <a href="<?= e(url_path($creator['slug'], $project['slug'])) ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                <img src="<?= e($media->coverUrl($creator, $project)) ?>" alt="" class="cm-thumb rounded">
                <span class="fw-semibold"><?= e($project['name']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
