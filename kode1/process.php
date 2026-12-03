<?php
// Завдання 7. Обробка даних HTML-форми

// Перевірка методу передачі даних
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Отримання даних із форми
    $firstName = $_POST["first_name"] ?? "";
    $lastName = $_POST["last_name"] ?? "";

    // Перевірка типу даних
    if (!is_string($firstName) || !is_string($lastName)) {
        echo "Помилка: некоректний тип даних";
        exit;
    }

    // Видалення зайвих пробілів
    $firstName = trim($firstName);
    $lastName = trim($lastName);

    // Перевірка на порожні значення
    if ($firstName == "" || $lastName == "") {
        echo "Помилка: заповніть усі поля!";
    } else {

        // Захист виведених даних
        $firstName = htmlspecialchars($firstName, ENT_QUOTES, "UTF-8");
        $lastName = htmlspecialchars($lastName, ENT_QUOTES, "UTF-8");

        // Виведення привітання
        echo "<h2>Вітаємо!</h2>";
        echo "Привіт, " . $firstName . " " . $lastName . "!";
    }

} else {
    echo "Дані не були надіслані через форму";
}
?>