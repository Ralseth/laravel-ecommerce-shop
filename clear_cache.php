<?php
// Очистка кэша Laravel
echo "<h2>Очистка кэша Laravel</h2>";

// Очистка кэша конфигурации
if (file_exists('bootstrap/cache/config.php')) {
    unlink('bootstrap/cache/config.php');
    echo "<p>✅ Кэш конфигурации очищен</p>";
} else {
    echo "<p>ℹ️ Кэш конфигурации не найден</p>";
}

// Очистка кэша маршрутов
if (file_exists('bootstrap/cache/routes.php')) {
    unlink('bootstrap/cache/routes.php');
    echo "<p>✅ Кэш маршрутов очищен</p>";
} else {
    echo "<p>ℹ️ Кэш маршрутов не найден</p>";
}

// Очистка кэша представлений
if (file_exists('bootstrap/cache/views.php')) {
    unlink('bootstrap/cache/views.php');
    echo "<p>✅ Кэш представлений очищен</p>";
} else {
    echo "<p>ℹ️ Кэш представлений не найден</p>";
}

// Очистка кэша приложения
if (file_exists('bootstrap/cache/packages.php')) {
    unlink('bootstrap/cache/packages.php');
    echo "<p>✅ Кэш пакетов очищен</p>";
} else {
    echo "<p>ℹ️ Кэш пакетов не найден</p>";
}

// Очистка кэша сервисов
if (file_exists('bootstrap/cache/services.php')) {
    unlink('bootstrap/cache/services.php');
    echo "<p>✅ Кэш сервисов очищен</p>";
} else {
    echo "<p>ℹ️ Кэш сервисов не найден</p>";
}

echo "<hr>";
echo "<p><strong>Кэш полностью очищен!</strong></p>";
echo "<p>Теперь можете удалить этот файл и проверить работу сайта.</p>";
echo "<p><a href='./'>Перейти на главную страницу</a></p>";
?>
