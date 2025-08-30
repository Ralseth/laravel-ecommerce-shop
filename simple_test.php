<?php
// Простая тестовая страница
echo "<h1>Простая тестовая страница</h1>";

// Проверка PHP
echo "<p>Если вы видите этот текст, то PHP работает.</p>";

// Проверка базы данных
try {
    $host = 'sql211.infinityfree.com';
    $dbname = 'if0_39820957_project_shop';
    $username = 'if0_39820957';
    $password = 'gV43hRoEFrKdHm';

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<p>✅ База данных работает!</p>";

    // Попытка получить категории
    try {
        $stmt = $pdo->query("SELECT name FROM categories LIMIT 3");
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (count($categories) > 0) {
            echo "<h3>Категории:</h3>";
            echo "<ul>";
            foreach ($categories as $category) {
                echo "<li>- $category</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Категории не найдены</p>";
        }
    } catch (Exception $e) {
        echo "<p>Ошибка при получении категорий: " . $e->getMessage() . "</p>";
    }

} catch (Exception $e) {
    echo "<p>❌ Ошибка базы данных: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='./'>Попробовать главную страницу</a></p>";
echo "<p><a href='login'>Попробовать админку</a></p>";
?>
