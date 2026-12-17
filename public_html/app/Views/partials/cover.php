<?php
/** @var string $coverUrl */
/** @var string $coverAlt */
/** @var string $coverClass */
$coverClass = $coverClass ?? 'cm-cover';
?>
<img src="<?= e($coverUrl) ?>" alt="<?= e($coverAlt ?? '') ?>" class="<?= e($coverClass) ?> img-fluid rounded shadow-sm">
