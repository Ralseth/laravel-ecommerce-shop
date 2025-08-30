<?php
// Тест пагинации
echo "<h1>Тест пагинации</h1>";

try {
    $pdo = new PDO("mysql:host=sql211.infinityfree.com;dbname=if0_39820957_project_shop;charset=utf8mb4",
                   "if0_39820957", "gV43hRoEFrKdHm");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Получаем общее количество товаров
    $totalStmt = $pdo->query("SELECT COUNT(*) FROM products");
    $totalProducts = $totalStmt->fetchColumn();

    echo "<p><strong>Всего товаров в базе:</strong> {$totalProducts}</p>";

    // Настройки пагинации
    $perPage = 6;
    $currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $offset = ($currentPage - 1) * $perPage;
    $totalPages = ceil($totalProducts / $perPage);

    echo "<p><strong>Товаров на страницу:</strong> {$perPage}</p>";
    echo "<p><strong>Текущая страница:</strong> {$currentPage}</p>";
    echo "<p><strong>Всего страниц:</strong> {$totalPages}</p>";
    echo "<p><strong>Смещение:</strong> {$offset}</p>";

    // Получаем товары для текущей страницы
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}");
    $products = $stmt->fetchAll(PDO::FETCH_OBJ);

    echo "<p><strong>Товаров на текущей странице:</strong> " . count($products) . "</p>";

    // Показываем товары
    echo "<h2>Товары на странице {$currentPage}:</h2>";
    foreach ($products as $product) {
        echo "<div style='border: 1px solid #ccc; margin: 10px; padding: 10px;'>";
        echo "<strong>ID:</strong> {$product->id}<br>";
        echo "<strong>Название:</strong> {$product->name}<br>";
        echo "<strong>Slug:</strong> {$product->slug}<br>";
        echo "<strong>Цена:</strong> {$product->price}₽<br>";
        echo "</div>";
    }

    // Показываем пагинацию
    if ($totalPages > 1) {
        echo "<h2>Пагинация:</h2>";
        echo "<div style='text-align: center; margin: 20px;'>";

        if ($currentPage > 1) {
            echo "<a href='?page=" . ($currentPage - 1) . "' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none;'>Предыдущая</a>";
        }

        $startPage = max(1, $currentPage - 2);
        $endPage = min($totalPages, $currentPage + 2);

        for ($i = $startPage; $i <= $endPage; $i++) {
            $active = $i == $currentPage ? "background: #007bff; color: white;" : "";
            echo "<a href='?page={$i}' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none; {$active}'>{$i}</a>";
        }

        if ($currentPage < $totalPages) {
            echo "<a href='?page=" . ($currentPage + 1) . "' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none;'>Следующая</a>";
        }

        echo "</div>";
    } else {
        echo "<p><strong>Пагинация не нужна</strong> - всего одна страница</p>";
    }

} catch (Exception $e) {
    echo "<h1>Ошибка:</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
