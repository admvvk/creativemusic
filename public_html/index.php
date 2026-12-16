<?php
declare(strict_types=1);

$dbOk = false;
$dbVersion = null;

try {
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        getenv('DB_HOST') ?: 'db',
        getenv('DB_PORT') ?: '3306',
        getenv('DB_NAME') ?: ''
    );
    $pdo = new PDO(
        $dsn,
        getenv('DB_USER') ?: '',
        getenv('DB_PASSWORD') ?: '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 3,
        ]
    );
    $dbVersion = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
    $dbOk = true;
} catch (Throwable $e) {
    error_log('Database connection failed: ' . $e->getMessage());
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CreativeMusic dev</title>
</head>
<body>
    <h1>CreativeMusic — dev</h1>
    <p>Окружение разработки готово.</p>
    <ul>
        <li>Web: Apache + PHP <?= htmlspecialchars(PHP_VERSION, ENT_QUOTES, 'UTF-8') ?></li>
        <li>DB: <?= $dbOk ? 'подключена (' . htmlspecialchars((string) $dbVersion, ENT_QUOTES, 'UTF-8') . ')' : 'недоступна' ?></li>
    </ul>
</body>
</html>
