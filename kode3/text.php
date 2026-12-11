<?php

$logFile = __DIR__ . '/log.txt';

// Перевірка, чи надійшов текст із форми
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['usertext'])) {

    $userText = trim($_POST['usertext']);

    if ($userText !== '') {
        // Запис тексту у файл
        file_put_contents($logFile, $userText . PHP_EOL, FILE_APPEND);
        echo "<h2>Текст успішно збережено!</h2>";

    } else {
        echo "Введіть текст!";
    }
}

// Читання інформації з файлу
if (file_exists($logFile)) {

    $content = file_get_contents($logFile);
    echo "<h2>Вміст файлу log.txt:</h2>";
    echo "<pre>" . htmlspecialchars($content) . "</pre>";

} else {
    echo "Файл log.txt ще не створено.";
}
?>

<br><br>
<a href="index.html">Повернутися на головну сторінку</a>