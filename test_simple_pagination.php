<?php
/**
 * Простой тест пагинации без Laravel
 */

// Имитируем GET параметр page
$_GET['page'] = isset($_GET['page']) ? $_GET['page'] : 1;

try {
    $pdo = new PDO("mysql:host=sql211.infinityfree.com;dbname=if0_39820957_project_shop;charset=utf8mb4",
                   "if0_39820957", "gV43hRoEFrKdHm");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Получаем общее количество товаров
    $totalStmt = $pdo->prepare("SELECT COUNT(*) FROM products");
    $totalStmt->execute();
    $totalProducts = $totalStmt->fetchColumn();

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
    if (!isset($categories)) $categories = [];

    echo "<!DOCTYPE html>";
    echo "<html lang='ru'>";
    echo "<head>";
    echo "<meta charset='utf-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1'>";
    echo "<title>Тест пагинации</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "</head>";
    echo "<body>";

    echo "<div class='container mt-4'>";
    echo "<h1>Тест пагинации</h1>";
    echo "<p><strong>Всего товаров:</strong> {$totalProducts}</p>";
    echo "<p><strong>Товаров на странице:</strong> {$perPage}</p>";
    echo "<p><strong>Всего страниц:</strong> {$totalPages}</p>";
    echo "<p><strong>Текущая страница:</strong> {$currentPage}</p>";
    echo "<p><strong>Смещение:</strong> {$offset}</p>";

    echo "<h2>Товары на текущей странице:</h2>";
    if (!empty($products)) {
        echo "<div class='row'>";
        foreach ($products as $product) {
            echo "<div class='col-md-4 mb-3'>";
            echo "<div class='card'>";
            echo "<div class='card-body'>";
            echo "<h5 class='card-title'>{$product->name}</h5>";
            echo "<p class='card-text'>Цена: {$product->price}₽</p>";
            echo "<p class='card-text'><small>Slug: {$product->slug}</small></p>";
            echo "</div>";
            echo "</div>";
            echo "</div>";
        }
        echo "</div>";
    } else {
        echo "<p>Товары не найдены</p>";
    }

    echo "<h2>Пагинация:</h2>";
    if ($pagination['total_pages'] > 1) {
        echo "<nav aria-label='Навигация по страницам'>";
        echo "<ul class='pagination justify-content-center'>";

        // Предыдущая страница
        if ($pagination['current_page'] > 1) {
            echo "<li class='page-item'>";
            echo "<a class='page-link' href='?page=" . ($pagination['current_page'] - 1) . "'>Предыдущая</a>";
            echo "</li>";
        }

        // Номера страниц
        $startPage = max(1, $pagination['current_page'] - 2);
        $endPage = min($pagination['total_pages'], $pagination['current_page'] + 2);

        // Первая страница
        if ($startPage > 1) {
            echo "<li class='page-item'>";
            echo "<a class='page-link' href='?page=1'>1</a>";
            echo "</li>";
            if ($startPage > 2) {
                echo "<li class='page-item disabled'>";
                echo "<span class='page-link'>...</span>";
                echo "</li>";
            }
        }

        // Основные страницы
        for ($i = $startPage; $i <= $endPage; $i++) {
            $activeClass = $i == $pagination['current_page'] ? 'active' : '';
            echo "<li class='page-item {$activeClass}'>";
            echo "<a class='page-link' href='?page={$i}'>{$i}</a>";
            echo "</li>";
        }

        // Последняя страница
        if ($endPage < $pagination['total_pages']) {
            if ($endPage < $pagination['total_pages'] - 1) {
                echo "<li class='page-item disabled'>";
                echo "<span class='page-link'>...</span>";
                echo "</li>";
            }
            echo "<li class='page-item'>";
            echo "<a class='page-link' href='?page={$pagination['total_pages']}'>{$pagination['total_pages']}</a>";
            echo "</li>";
        }

        // Следующая страница
        if ($pagination['current_page'] < $pagination['total_pages']) {
            echo "<li class='page-item'>";
            echo "<a class='page-link' href='?page=" . ($pagination['current_page'] + 1) . "'>Следующая</a>";
            echo "</li>";
        }

        echo "</ul>";
        echo "</nav>";
    }

    echo "<div class='text-center mt-4'>";
    echo "<a href='test_simple_pagination.php' class='btn btn-primary'>Сбросить</a>";
    echo "</div>";

    echo "</div>";
    echo "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js'></script>";
    echo "</body>";
    echo "</html>";

} catch (Exception $e) {
    echo '<h1>Ошибка базы данных</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
}
?>
