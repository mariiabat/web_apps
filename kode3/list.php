<?php

// Шлях до папки uploads
$uploadDir = __DIR__ . '/uploads/';

// Перевірка існування папки
if (is_dir($uploadDir)) {

    // Отримання списку файлів
    $files = scandir($uploadDir);
    echo "<h2>Список завантажених файлів:</h2>";
    $hasFiles = false;

    foreach ($files as $file) {

        // Пропускаємо службові елементи
        if ($file == "." || $file == "..") {
            continue;
        }

        if (is_file($uploadDir . $file)) {
            $hasFiles = true;
            echo htmlspecialchars($file);
            echo " — <a href='uploads/" .rawurlencode($file) . "' download>Завантажити</a><br><br>";
        }
    }

    if (!$hasFiles) {
        echo "Папка uploads порожня.";
    }

} else {
    echo "Папку uploads не знайдено.";

}
?>

<br><br>
<a href="index.html">Повернутися на головну сторінку</a>