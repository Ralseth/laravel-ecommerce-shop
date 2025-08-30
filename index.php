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
        // Простая маршрутизация без Laravel
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $uri = parse_url($uri, PHP_URL_PATH);

        // Убираем trailing slash
        $uri = rtrim($uri, '/');
        if (empty($uri)) $uri = '/';

        // Простые маршруты
        if ($uri === '/' || $uri === '/catalog') {
            // Главная страница - все товары с пагинацией
            try {
                $pdo = new PDO("mysql:host=sql211.infinityfree.com;dbname=if0_39820957_project_shop;charset=utf8mb4",
                               "if0_39820957", "gV43hRoEFrKdHm");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Получаем общее количество товаров
                $totalStmt = $pdo->prepare("SELECT COUNT(*) FROM products");
                $totalStmt->execute();
                $totalProducts = $totalStmt->fetchColumn();

                // Проверяем, есть ли товары в базе
                if ($totalProducts == 0) {
                    $products = [];
                    $categories = [];
                    $pagination = [
                        'current_page' => 1,
                        'total_pages' => 0,
                        'per_page' => $perPage,
                        'total' => 0
                    ];
                    include __DIR__.'/resources/views/categories/index.blade.php';
                    exit;
                }

                // Настройки пагинации
                $perPage = 6;
                $currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
                $offset = ($currentPage - 1) * $perPage;
                $totalPages = ceil($totalProducts / $perPage);

                // Проверяем, что текущая страница не превышает общее количество страниц
                if ($currentPage > $totalPages && $totalPages > 0) {
                    $currentPage = $totalPages;
                    $offset = ($currentPage - 1) * $perPage;
                }

                // Получаем товары для текущей страницы
                $stmt = $pdo->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT ? OFFSET ?");
                $stmt->bindValue(1, $perPage, PDO::PARAM_INT);
                $stmt->bindValue(2, $offset, PDO::PARAM_INT);
                $stmt->execute();
                $products = $stmt->fetchAll(PDO::FETCH_OBJ);

                // Получаем все категории для меню
                $stmt = $pdo->prepare("SELECT * FROM categories ORDER BY name");
                $stmt->execute();
                $categories = $stmt->fetchAll(PDO::FETCH_OBJ);

                // Передаем данные для пагинации
                $pagination = [
                    'current_page' => $currentPage,
                    'total_pages' => $totalPages,
                    'per_page' => $perPage,
                    'total' => $totalProducts
                ];

                // Проверяем, что все необходимые переменные существуют
                if (!isset($products)) $products = [];

                // Отладочная информация
                if (isset($_GET['debug'])) {
                    echo "<div style='background: #f8f9fa; padding: 15px; margin: 15px; border: 1px solid #dee2e6; border-radius: 5px;'>";
                    echo "<h4>Отладка пагинации:</h4>";
                    echo "<p><strong>totalProducts:</strong> {$totalProducts}</p>";
                    echo "<p><strong>perPage:</strong> {$perPage}</p>";
                    echo "<p><strong>currentPage:</strong> {$currentPage}</p>";
                    echo "<p><strong>offset:</strong> {$offset}</p>";
                    echo "<p><strong>totalPages:</strong> {$totalPages}</p>";
                    echo "<p><strong>products count:</strong> " . count($products) . "</p>";
                    echo "<p><strong>categories count:</strong> " . count($categories) . "</p>";
                    echo "<pre><strong>pagination array:</strong> " . print_r($pagination, true) . "</pre>";
                    echo "</div>";
                }

                include __DIR__.'/resources/views/categories/index.blade.php';
            } catch (Exception $e) {
                echo '<h1>Ошибка базы данных</h1>';
                echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<p><a href="/">Вернуться на главную</a></p>';
            }

        } elseif (preg_match('/^\/product\/(.+)$/', $uri, $matches)) {
            // Страница товара
            $productSlug = $matches[1];

            try {
                $pdo = new PDO("mysql:host=sql211.infinityfree.com;dbname=if0_39820957_project_shop;charset=utf8mb4",
                               "if0_39820957", "gV43hRoEFrKdHm");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Получаем товар
                $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p
                                     LEFT JOIN categories c ON p.category_id = c.id
                                     WHERE p.slug = ?");
                $stmt->execute([$productSlug]);
                $product = $stmt->fetch(PDO::FETCH_OBJ);

                if ($product) {
                    include __DIR__.'/resources/views/products/show.blade.php';
                } else {
                    http_response_code(404);
                    echo '<h1>Товар не найден</h1>';
                    echo '<p><a href="/">Вернуться на главную</a></p>';
                }
            } catch (Exception $e) {
                echo '<h1>Ошибка базы данных</h1>';
                echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
                echo '<p><a href="/">Вернуться на главную</a></p>';
            }

        } elseif ($uri === '/login') {
            // Страница входа
            include __DIR__.'/resources/views/auth/login.blade.php';
        } elseif (strpos($uri, '/admin') === 0) {
            // Админка
            include __DIR__.'/resources/views/admin/categories/index.blade.php';
        } else {
            // 404
            http_response_code(404);
            echo '<h1>404 - Страница не найдена</h1>';
            echo '<p><a href="/">Вернуться на главную</a></p>';
        }
        exit;
    }

} catch (Exception $e) {
    // Обработка ошибок
    if (isset($_GET['debug']) || $_SERVER['SERVER_NAME'] === 'localhost') {
        echo '<h1>Ошибка Laravel</h1>';
        echo '<p><strong>Сообщение:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<p><strong>Файл:</strong> ' . htmlspecialchars($e->getFile()) . ':' . $e->getLine() . '</p>';
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        echo '<h1>Временная ошибка</h1>';
        echo '<p>Сайт временно недоступен. Попробуйте позже.</p>';
        echo '<p><a href="/>Обновить страницу</a></p>';
    }
}
