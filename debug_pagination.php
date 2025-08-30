<?php
echo "<h1>Отладка пагинации</h1>";

try {
    $pdo = new PDO("mysql:host=sql211.infinityfree.com;dbname=if0_39820957_project_shop;charset=utf8mb4",
                   "if0_39820957", "gV43hRoEFrKdHm");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Получаем общее количество товаров
    $totalStmt = $pdo->query("SELECT COUNT(*) FROM products");
    $totalProducts = $totalStmt->fetchColumn();

    echo "<p><strong>Всего товаров:</strong> {$totalProducts}</p>";

    // Настройки пагинации
    $perPage = 6;
    $currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $offset = ($currentPage - 1) * $perPage;
    $totalPages = ceil($totalProducts / $perPage);

    echo "<p><strong>Страниц:</strong> {$totalPages}</p>";
    echo "<p><strong>Текущая страница:</strong> {$currentPage}</p>";

    // Получаем товары для текущей страницы
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}");
    $products = $stmt->fetchAll(PDO::FETCH_OBJ);

    echo "<p><strong>Товаров на странице:</strong> " . count($products) . "</p>";

    // Показываем товары
    foreach ($products as $product) {
        echo "<div style='border: 1px solid #ccc; margin: 10px; padding: 10px;'>";
        echo "<strong>ID:</strong> {$product->id} | ";
        echo "<strong>Название:</strong> {$product->name} | ";
        echo "<strong>Цена:</strong> {$product->price}₽";
        echo "</div>";
    }

    // Показываем пагинацию
    if ($totalPages > 1) {
        echo "<h2>Пагинация:</h2>";
        echo "<div style='text-align: center; margin: 20px;'>";

        if ($currentPage > 1) {
            echo "<a href='?page=" . ($currentPage - 1) . "' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none;'>← Предыдущая</a>";
        }

        for ($i = 1; $i <= $totalPages; $i++) {
            $active = $i == $currentPage ? "background: #007bff; color: white;" : "";
            echo "<a href='?page={$i}' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none; {$active}'>{$i}</a>";
        }

        if ($currentPage < $totalPages) {
            echo "<a href='?page=" . ($currentPage + 1) . "' style='margin: 5px; padding: 10px; border: 1px solid #ccc; text-decoration: none;'>Следующая →</a>";
        }

        echo "</div>";
    }

} catch (Exception $e) {
    echo "<h1>Ошибка:</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>
