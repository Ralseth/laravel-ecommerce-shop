<?php
// Простая версия для тестирования без Laravel
echo "<h1>Тестовая страница</h1>";

// Проверяем наличие папки vendor
if (is_dir('vendor')) {
    echo "<p>✅ Папка vendor найдена</p>";

    if (file_exists('vendor/autoload.php')) {
        echo "<p>✅ vendor/autoload.php найден</p>";

        // Пытаемся загрузить Laravel
        try {
            require_once 'vendor/autoload.php';
            require_once 'bootstrap/app.php';

            echo "<p>✅ Laravel загружен успешно!</p>";
            echo "<p><a href='./'>Попробовать главную страницу</a></p>";

        } catch (Exception $e) {
            echo "<p>❌ Ошибка загрузки Laravel: " . $e->getMessage() . "</p>";
        }

    } else {
        echo "<p>❌ vendor/autoload.php не найден</p>";
    }
} else {
    echo "<p>❌ Папка vendor не найдена</p>";
}

echo "<hr>";
echo "<p><a href='test_db.php'>Тест базы данных</a></p>";
echo "<p><a href='simple_test.php'>Простая тестовая страница</a></p>";
?>
