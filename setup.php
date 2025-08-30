<?php
// Настройка Laravel на InfinityFree
echo "<h1>Настройка Laravel на InfinityFree</h1>";

// 1. Генерация APP_KEY
echo "<h3>1. Генерация APP_KEY...</h3>";
if (file_exists('.env')) {
    $envContent = file_get_contents('.env');
    if (strpos($envContent, 'APP_KEY=base64:') !== false) {
        echo "<p>✅ APP_KEY уже существует</p>";
    } else {
        echo "<p>❌ APP_KEY не найден в .env</p>";
    }
} else {
    echo "<p>❌ Файл .env не найден</p>";
}

echo "<hr>";

// 2. Очистка кэша
echo "<h3>2. Очистка кэша...</h3>";
$cacheFiles = [
    'bootstrap/cache/config.php',
    'bootstrap/cache/routes.php',
    'bootstrap/cache/views.php',
    'bootstrap/cache/packages.php',
    'bootstrap/cache/services.php'
];

$cacheCleared = 0;
foreach ($cacheFiles as $file) {
    if (file_exists($file)) {
        if (unlink($file)) {
            $cacheCleared++;
        }
    }
}

if ($cacheCleared > 0) {
    echo "<p>✅ Кэш очищен ($cacheCleared файлов)</p>";
} else {
    echo "<p>ℹ️ Кэш уже очищен</p>";
}

echo "<hr>";

// 3. Проверка базы данных
echo "<h3>3. Проверка базы данных...</h3>";
try {
    $host = 'sql211.infinityfree.com';
    $dbname = 'if0_39820957_project_shop';
    $username = 'if0_39820957';
    $password = 'gV43hRoEFrKdHm';

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<p>✅ База данных подключена успешно</p>";

    // Проверка таблиц
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (count($tables) > 0) {
        echo "<p>✅ Найдено таблиц: " . count($tables) . "</p>";

        // Проверка важных таблиц
        $importantTables = ['users', 'categories', 'products'];
        foreach ($importantTables as $table) {
            if (in_array($table, $tables)) {
                $countStmt = $pdo->query("SELECT COUNT(*) FROM `$table`");
                $count = $countStmt->fetchColumn();
                echo "<p>✅ Таблица $table: $count записей</p>";
            } else {
                echo "<p>❌ Таблица $table не найдена</p>";
            }
        }
    } else {
        echo "<p>❌ Таблицы не найдены</p>";
    }

} catch (Exception $e) {
    echo "<p>❌ Ошибка БД: " . $e->getMessage() . "</p>";
}

echo "<hr>";

// 4. Проверка файлов
echo "<h3>4. Проверка файлов...</h3>";
$requiredFolders = ['app', 'bootstrap', 'config', 'database', 'resources', 'routes', 'storage', 'vendor'];
foreach ($requiredFolders as $folder) {
    if (is_dir($folder)) {
        echo "<p>✅ Папка $folder существует</p>";
    } else {
        echo "<p>❌ Папка $folder не найдена</p>";
    }
}

echo "<hr>";

// 5. Следующие шаги
echo "<h3>5. Следующие шаги:</h3>";
echo "<ol>";
echo "<li>Удалите файл setup.php</li>";
echo "<li>Откройте сайт в браузере</li>";
echo "<li>Проверьте работу админки</li>";
echo "</ol>";

echo "<hr>";
echo "<p><strong>Настройка завершена!</strong> Теперь можно удалить этот файл.</p>";
echo "<p><a href='./'>Перейти на главную страницу</a></p>";
echo "<p><a href='test_laravel.php'>Тест Laravel</a></p>";
echo "<p><a href='test_db.php'>Тест базы данных</a></p>";
?>
