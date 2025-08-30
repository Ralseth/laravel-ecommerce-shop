<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 * Адаптировано для InfinityFree без папки public
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Проверяем наличие основных файлов
if (!file_exists(__DIR__.'/bootstrap/app.php')) {
    die('Laravel bootstrap/app.php не найден. Проверьте структуру проекта.');
}

// Загружаем Laravel
try {
    // Загружаем автозагрузчик
    if (file_exists(__DIR__.'/vendor/autoload.php')) {
        require __DIR__.'/vendor/autoload.php';

        // Bootstrap Laravel and handle the request...
        /** @var Application $app */
        $app = require_once __DIR__.'/bootstrap/app.php';

        $app->handleRequest(Request::capture());

    } else {
        die('Папка vendor не найдена. Выполните composer install');
    }

} catch (Exception $e) {
    // Обработка ошибок
    if (isset($_GET['debug']) || $_SERVER['SERVER_NAME'] === 'localhost') {
        echo '<h1>Ошибка Laravel</h1>';
        echo '<p><strong>Сообщение:</strong> ' . $e->getMessage() . '</p>';
        echo '<p><strong>Файл:</strong> ' . $e->getFile() . ':' . $e->getLine() . '</p>';
        echo '<pre>' . $e->getTraceAsString() . '</pre>';
    } else {
        echo '<h1>Временная ошибка</h1>';
        echo '<p>Сайт временно недоступен. Попробуйте позже.</p>';
        echo '<p><a href="/">Обновить страницу</a></p>';
    }
}
