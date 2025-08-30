<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 * Адаптировано для InfinityFree без папки public
 */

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
        $app = require_once __DIR__.'/bootstrap/app.php';

        // Используем полные имена классов
        $request = \Illuminate\Http\Request::capture();
        $app->handleRequest($request);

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
                $totalStmt = $pdo->query("SELECT COUNT(*) FROM products");
                $totalProducts = $totalStmt->fetchColumn();

                // Настройки пагинации
                $perPage = 6;
                $currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
                $offset = ($currentPage - 1) * $perPage;
                $totalPages = ceil($totalProducts / $perPage);

                // Получаем товары для текущей страницы
                $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}");
                $products = $stmt->fetchAll(PDO::FETCH_OBJ);

                // Получаем все категории для меню
                $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
                $categories = $stmt->fetchAll(PDO::FETCH_OBJ);

                // Передаем данные для пагинации
                $pagination = [
                    'current_page' => $currentPage,
                    'total_pages' => $totalPages,
                    'per_page' => $perPage,
                    'total' => $totalProducts
                ];

                include __DIR__.'/resources/views/categories/index.blade.php';
            } catch (Exception $e) {
                echo '<h1>Ошибка базы данных</h1>';
                echo '<p>' . $e->getMessage() . '</p>';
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
                echo '<p>' . $e->getMessage() . '</p>';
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
        echo '<p><strong>Сообщение:</strong> ' . $e->getMessage() . '</p>';
        echo '<p><strong>Файл:</strong> ' . $e->getFile() . ':' . $e->getLine() . '</p>';
        echo '<pre>' . $e->getTraceAsString() . '</pre>';
    } else {
        echo '<h1>Временная ошибка</h1>';
        echo '<p>Сайт временно недоступен. Попробуйте позже.</p>';
        echo '<p><a href="/">Обновить страницу</a></p>';
    }
}
