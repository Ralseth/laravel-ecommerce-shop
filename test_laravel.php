<?php
// Тест Laravel
echo "<h2>Тест Laravel</h2>";

// 1. Проверка автозагрузчика
echo "<h3>1. Проверка автозагрузчика:</h3>";
if (file_exists('vendor/autoload.php')) {
    echo "<p>✅ vendor/autoload.php существует</p>";

    try {
        require_once 'vendor/autoload.php';
        echo "<p>✅ Автозагрузчик загружен</p>";
    } catch (Exception $e) {
        echo "<p>❌ Ошибка загрузки автозагрузчика: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>❌ vendor/autoload.php не найден</p>";
}

echo "<hr>";

// 2. Проверка bootstrap/app.php
echo "<h3>2. Проверка bootstrap/app.php:</h3>";
if (file_exists('bootstrap/app.php')) {
    echo "<p>✅ bootstrap/app.php существует</p>";

    try {
        $app = require_once 'bootstrap/app.php';
        echo "<p>✅ Laravel приложение создано</p>";
    } catch (Exception $e) {
        echo "<p>❌ Ошибка создания приложения: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>❌ bootstrap/app.php не найден</p>";
}

echo "<hr>";

// 3. Проверка .env
echo "<h3>3. Проверка .env:</h3>";
if (file_exists('.env')) {
    echo "<p>✅ .env файл существует</p>";

    // Загружаем переменные окружения
    $envContent = file_get_contents('.env');
    if (strpos($envContent, 'DB_HOST=sql211.infinityfree.com') !== false) {
        echo "<p>✅ DB_HOST правильный</p>";
    } else {
        echo "<p>❌ DB_HOST неправильный</p>";
    }
} else {
    echo "<p>❌ .env файл не найден</p>";
}

echo "<hr>";

// 4. Проверка папок
echo "<h3>4. Проверка папок:</h3>";
$requiredFolders = ['app', 'bootstrap', 'config', 'database', 'resources', 'routes', 'storage', 'vendor'];
foreach ($requiredFolders as $folder) {
    if (is_dir($folder)) {
        echo "<p>✅ Папка $folder существует</p>";
    } else {
        echo "<p>❌ Папка $folder не найдена</p>";
    }
}

echo "<hr>";

// 5. Проверка файлов
echo "<h3>5. Проверка файлов:</h3>";
$requiredFiles = ['artisan', 'composer.json', 'public/index.php'];
foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo "<p>✅ Файл $file существует</p>";
    } else {
        echo "<p>❌ Файл $file не найден</p>";
    }
}

echo "<hr>";

// 6. Проверка прав доступа
echo "<h3>6. Проверка прав доступа:</h3>";
if (is_writable('storage')) {
    echo "<p>✅ Папка storage доступна для записи</p>";
} else {
    echo "<p>❌ Папка storage недоступна для записи</p>";
}

if (is_writable('bootstrap/cache')) {
    echo "<p>✅ Папка bootstrap/cache доступна для записи</p>";
} else {
    echo "<p>❌ Папка bootstrap/cache недоступна для записи</p>";
}

echo "<hr>";
echo "<p><strong>Тест завершен!</strong></p>";
echo "<p><a href='./'>Перейти на главную страницу</a></p>";
echo "<p><a href='test_db.php'>Тест базы данных</a></p>";
echo "<p><a href='clear_cache.php'>Очистить кэш</a></p>";
?>
