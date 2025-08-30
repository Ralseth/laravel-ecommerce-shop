<?php
/**
 * Тест исправленной пагинации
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

    echo "<h1>Тест пагинации</h1>";
    echo "<p>Всего товаров: {$totalProducts}</p>";
    echo "<p>Товаров на странице: {$perPage}</p>";
    echo "<p>Всего страниц: {$totalPages}</p>";
    echo "<p>Текущая страница: {$currentPage}</p>";
    echo "<p>Смещение: {$offset}</p>";
    
    echo "<h2>Товары на текущей странице:</h2>";
    if (!empty($products)) {
        foreach ($products as $product) {
            echo "<div style='border: 1px solid #ccc; margin: 10px; padding: 10px;'>";
            echo "<strong>{$product->name}</strong><br>";
            echo "Цена: {$product->price}₽<br>";
            echo "Slug: {$product->slug}<br>";
            echo "</div>";
        }
    } else {
        echo "<p>Товары не найдены</p>";
    }

    echo "<h2>Пагинация:</h2>";
    if ($pagination['total_pages'] > 1) {
        echo "<div style='text-align: center; margin: 20px;'>";
        
        // Предыдущая страница
        if ($pagination['current_page'] > 1) {
            echo "<a href='?page=" . ($pagination['current_page'] - 1) . "' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none;'>Предыдущая</a>";
        }

        // Номера страниц
        $startPage = max(1, $pagination['current_page'] - 2);
        $endPage = min($pagination['total_pages'], $pagination['current_page'] + 2);

        // Первая страница
        if ($startPage > 1) {
            echo "<a href='?page=1' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none;'>1</a>";
            if ($startPage > 2) {
                echo "<span style='margin: 5px; padding: 10px;'>...</span>";
            }
        }

        // Основные страницы
        for ($i = $startPage; $i <= $endPage; $i++) {
            $style = $i == $pagination['current_page'] ? 
                "margin: 5px; padding: 10px; border: 1px solid #007bff; background: #007bff; color: white; text-decoration: none;" :
                "margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none;";
            echo "<a href='?page={$i}' style='{$style}'>{$i}</a>";
        }

        // Последняя страница
        if ($endPage < $pagination['total_pages']) {
            if ($endPage < $pagination['total_pages'] - 1) {
                echo "<span style='margin: 5px; padding: 10px;'>...</span>";
            }
            echo "<a href='?page={$pagination['total_pages']}' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none;'>{$pagination['total_pages']}</a>";
        }

        // Следующая страница
        if ($pagination['current_page'] < $pagination['total_pages']) {
            echo "<a href='?page=" . ($pagination['current_page'] + 1) . "' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none;'>Следующая</a>";
        }
        
        echo "</div>";
    }

    echo "<p><a href='test_pagination_fixed.php'>Сбросить</a></p>";

} catch (Exception $e) {
    echo '<h1>Ошибка базы данных</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
}
?>
