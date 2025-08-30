<?php
// Тест отображения изображений
echo "<h1>Тест изображений</h1>";

// Проверяем наличие папки images
if (is_dir('images')) {
    echo "<p>✅ Папка images найдена</p>";

    if (is_dir('images/products')) {
        echo "<p>✅ Папка images/products найдена</p>";

        // Получаем список файлов
        $files = scandir('images/products');
        $imageFiles = array_filter($files, function($file) {
            return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif']);
        });

        echo "<p>Найдено изображений: " . count($imageFiles) . "</p>";

        // Показываем несколько изображений для теста
        echo "<h3>Тест отображения:</h3>";
        echo "<div style='display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;'>";

        $count = 0;
        foreach ($imageFiles as $file) {
            if ($count >= 6) break; // Показываем только первые 6

            $imagePath = "images/products/" . $file;
            echo "<div style='border: 1px solid #ddd; padding: 10px; text-align: center;'>";
            echo "<p><strong>$file</strong></p>";
            echo "<img src='/$imagePath' style='max-width: 100%; height: 150px; object-fit: cover;' alt='$file'>";
            echo "<p>Путь: /$imagePath</p>";
            echo "</div>";
            $count++;
        }

        echo "</div>";

    } else {
        echo "<p>❌ Папка images/products не найдена</p>";
    }
} else {
    echo "<p>❌ Папка images не найдена</p>";
}

echo "<hr>";
echo "<p><a href='./'>Вернуться на главную</a></p>";
?>
