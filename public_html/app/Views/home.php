<?php
/** @var list<array{id:int,name:string,slug:string}> $creators */
/** @var \App\Support\Media $media */
?>
<h1 class="h2 mb-4">Креаторы</h1>

<?php if ($creators === []): ?>
    <div class="alert alert-light border">Пока нет ни одного креатора.</div>
<?php else: ?>
    <div class="list-group">
        <?php foreach ($creators as $creator): ?>
            <a href="<?= e(url_path($creator['slug'])) ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                <img src="<?= e($media->coverUrl($creator)) ?>" alt="" class="cm-thumb rounded">
                <span class="fw-semibold"><?= e($creator['name']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
