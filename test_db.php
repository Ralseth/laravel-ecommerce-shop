<?php
// Тест подключения к базе данных
echo "<h2>Тест подключения к базе данных</h2>";

// Параметры подключения
$host = 'sql211.infinityfree.com';
$dbname = 'if0_39820957_project_shop';
$username = 'if0_39820957';
$password = 'gV43hRoEFrKdHm';

echo "<h3>Параметры подключения:</h3>";
echo "<p><strong>Host:</strong> $host</p>";
echo "<p><strong>Database:</strong> $dbname</p>";
echo "<p><strong>Username:</strong> $username</p>";
echo "<p><strong>Password:</strong> " . str_repeat('*', strlen($password)) . "</p>";

try {
    // Подключение к базе данных
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h3>Тест подключения:</h3>";
    echo "<p>✅ Подключение к БД успешно!</p>";

    // Проверка таблиц
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    echo "<p><strong>Найдено таблиц:</strong> " . count($tables) . "</p>";

    if (count($tables) > 0) {
        echo "<ul>";
        foreach ($tables as $table) {
            // Подсчет записей в таблице
            $countStmt = $pdo->query("SELECT COUNT(*) FROM `$table`");
            $count = $countStmt->fetchColumn();
            echo "<li><strong>$table:</strong> $count записей</li>";
        }
        echo "</ul>";
    }

    // Проверка конкретных таблиц
    $importantTables = ['users', 'categories', 'products'];
    foreach ($importantTables as $table) {
        if (in_array($table, $tables)) {
            $countStmt = $pdo->query("SELECT COUNT(*) FROM `$table`");
            $count = $countStmt->fetchColumn();
            echo "<p><strong>Таблица $table:</strong> $count записей</p>";
        } else {
            echo "<p><strong>Таблица $table:</strong> не найдена</p>";
        }
    }

} catch (PDOException $e) {
    echo "<h3>Ошибка подключения:</h3>";
    echo "<p>❌ <strong>Ошибка:</strong> " . $e->getMessage() . "</p>";

    // Дополнительная диагностика
    echo "<h3>Диагностика:</h3>";

    // Проверка доступности хоста
    if (function_exists('fsockopen')) {
        $connection = @fsockopen($host, 3306, $errno, $errstr, 5);
        if ($connection) {
            echo "<p>✅ Хост $host доступен на порту 3306</p>";
            fclose($connection);
        } else {
            echo "<p>❌ Хост $host недоступен на порту 3306</p>";
        }
    }

    // Проверка расширения PDO
    if (extension_loaded('pdo')) {
        echo "<p>✅ Расширение PDO загружено</p>";
    } else {
        echo "<p>❌ Расширение PDO не загружено</p>";
    }

    if (extension_loaded('pdo_mysql')) {
        echo "<p>✅ Расширение PDO MySQL загружено</p>";
    } else {
        echo "<p>❌ Расширение PDO MySQL не загружено</p>";
    }
}

echo "<hr>";
echo "<p><a href='./'>Вернуться на главную</a></p>";
?>
