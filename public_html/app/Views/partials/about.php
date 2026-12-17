<?php
/** @var ?string $aboutText */
?>
<?php if ($aboutText !== null): ?>
    <div class="cm-about"><?= nl2br(e($aboutText)) ?></div>
<?php else: ?>
    <p class="text-body-secondary fst-italic mb-0">Описание пока не добавлено.</p>
<?php endif; ?>
