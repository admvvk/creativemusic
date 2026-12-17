<?php
/** @var string $pageTitle */
/** @var string $content */
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'CreativeMusic.fun') ?></title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap/5.3/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand bg-dark border-bottom border-body" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="/">CreativeMusic.fun</a>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    <?= $content ?? '' ?>
</main>

<footer class="border-top py-3 mt-auto">
    <div class="container text-body-secondary small">
        CreativeMusic.fun
    </div>
</footer>

<script src="/assets/vendor/bootstrap/5.3/bootstrap.bundle.min.js"></script>
<script src="/assets/js/player.js"></script>
</body>
</html>
