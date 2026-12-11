<?php

// Перевірка, чи файл був надісланий
if (isset($_FILES['myfile'])) {

    $file = $_FILES['myfile'];

    // Перевірка помилок завантаження
    if ($file['error'] !== UPLOAD_ERR_OK) {
        die("Помилка завантаження файлу!");
    }

    // Перевірка, чи файл завантажений через HTTP POST
    if (!is_uploaded_file($file['tmp_name'])) {
        die("Файл не був завантажений коректно!");
    }

    // Отримання розширення файлу
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Дозволені формати
    $allowed = ['png', 'jpg', 'jpeg'];
    if (!in_array($extension, $allowed)) {
        die("Дозволено завантажувати тільки PNG, JPG та JPEG!");
    }

    // Перевірка розміру (2 МБ)
    if ($file['size'] > 2 * 1024 * 1024) {
        die("Розмір файлу перевищує 2 МБ!");
    }

    // Перевірка, чи є файл справжнім зображенням
    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        die("Завантажений файл не є зображенням!");
    }

    // Створення шляху до папки uploads
    $uploadDir = __DIR__ . '/uploads/';

    // Створення папки, якщо її немає
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    // Отримання імені файлу
    $fileName = basename($file['name']);

    // Перевірка наявності файлу з таким ім'ям
    if (file_exists($uploadDir . $fileName)) {

    echo "<p>Файл з такою назвою вже існує!</p>";
    $name = pathinfo($fileName, PATHINFO_FILENAME);
    $fileName = $name . '_' . time() . '.' . $extension;
    echo "<p>Новий файл буде збережено під назвою: " . htmlspecialchars($fileName) . "</p>";
    }

    // Переміщення файлу в папку uploads
    if (move_uploaded_file($file['tmp_name'], $uploadDir . $fileName)) {

        echo "<h2>Файл успішно завантажено!</h2>";
        echo "Ім'я файлу: " . htmlspecialchars($fileName) . "<br>";
        echo "Тип файлу: " . htmlspecialchars($file['type']) . "<br>";
        echo "Розмір файлу: " . round($file['size'] / 1024, 2) . " КБ<br>";
        echo "<br><a href='uploads/" . rawurlencode($fileName) . "' download>Завантажити файл</a>";
    } else {
        echo "Не вдалося зберегти файл";
    }

} else {
    echo "Файл не вибрано";
}

echo "<br><br><a href='index.html'>Повернутися назад</a>";
?>