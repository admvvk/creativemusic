<?php
/** @var int $code */
/** @var string $message */
?>
<div class="py-5 text-center">
    <h1 class="display-4"><?= e((string) $code) ?></h1>
    <p class="lead"><?= e($message) ?></p>
    <a href="/" class="btn btn-primary">На главную</a>
</div>
