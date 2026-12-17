<?php

declare(strict_types=1);

$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(500);
    exit('Application dependencies are not installed.');
}
require $autoload;

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = __DIR__ . '/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url_path')) {
    /**
     * Собирает путь страницы из slug-сегментов с завершающим слешем.
     */
    function url_path(string ...$segments): string
    {
        if ($segments === []) {
            return '/';
        }

        return '/' . implode('/', array_map('rawurlencode', $segments)) . '/';
    }
}

$configPath = dirname(__DIR__) . '/config/config.php';
if (!is_file($configPath)) {
    http_response_code(500);
    exit('Configuration is missing.');
}

$config = require $configPath;
if (!is_array($config)) {
    http_response_code(500);
    exit('Invalid configuration.');
}

Flight::set('config', $config);
Flight::set('flight.views.path', __DIR__ . '/Views');
Flight::set('flight.views.restrict_to_path', true);
Flight::set('flight.log_errors', true);

$renderError = static function (int $code, string $title, string $message): void {
    http_response_code($code);
    Flight::response()->status($code);
    Flight::render('error', [
        'pageTitle' => $title,
        'code' => $code,
        'message' => $message,
    ], 'content');
    Flight::render('layout', ['pageTitle' => $title]);
};

Flight::map('notFound', static function () use ($renderError): void {
    $renderError(404, 'Страница не найдена', 'Запрошенная страница не найдена.');
});

Flight::map('error', static function (Throwable $exception) use ($renderError): void {
    error_log('[creativemusic] ' . $exception);
    $renderError(500, 'Ошибка сервера', 'Произошла внутренняя ошибка. Попробуйте позже.');
});

require __DIR__ . '/routes.php';

Flight::start();
