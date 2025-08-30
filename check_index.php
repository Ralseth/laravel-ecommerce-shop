<?php
echo "<h1>Проверка index.php</h1>";

// Проверяем, какой index.php выполняется
$indexContent = file_get_contents(__DIR__ . '/index.php');
if (strpos($indexContent, 'Передаем данные для пагинации') !== false) {
    echo "<p style='color: green;'><strong>✓ index.php содержит код пагинации</strong></p>";
} else {
    echo "<p style='color: red;'><strong>✗ index.php НЕ содержит код пагинации</strong></p>";
}

if (strpos($indexContent, '$pagination = [') !== false) {
    echo "<p style='color: green;'><strong>✓ index.php содержит переменную \$pagination</strong></p>";
} else {
    echo "<p style='color: red;'><strong>✗ index.php НЕ содержит переменную \$pagination</strong></p>";
}

// Проверяем размер файла
$fileSize = filesize(__DIR__ . '/index.php');
echo "<p><strong>Размер index.php:</strong> {$fileSize} байт</p>";

// Показываем первые 200 символов файла
echo "<h3>Начало index.php:</h3>";
echo "<pre>" . htmlspecialchars(substr($indexContent, 0, 200)) . "...</pre>";

// Проверяем, есть ли пагинация в представлении
$viewContent = file_get_contents(__DIR__ . '/resources/views/categories/index.blade.php');
if (strpos($viewContent, '<!-- Пагинация -->') !== false) {
    echo "<p style='color: green;'><strong>✓ Представление содержит комментарий пагинации</strong></p>";
} else {
    echo "<p style='color: red;'><strong>✗ Представление НЕ содержит комментарий пагинации</strong></p>";
}

if (strpos($viewContent, 'isset($pagination)') !== false) {
    echo "<p style='color: green;'><strong>✓ Представление содержит проверку \$pagination</strong></p>";
} else {
    echo "<p style='color: red;'><strong>✗ Представление НЕ содержит проверку \$pagination</strong></p>";
}

echo "<h3>Проверка переменных:</h3>";
echo "<p><strong>REQUEST_URI:</strong> " . ($_SERVER['REQUEST_URI'] ?? 'не задан') . "</p>";
echo "<p><strong>GET['page']:</strong> " . ($_GET['page'] ?? 'не задан') . "</p>";
?>
