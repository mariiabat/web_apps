
<?php
// Перевіряємо, чи була відправлена форма
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Отримуємо ім'я користувача
    $name = trim($_POST["name"]);

    if (!empty($name)) {
        // Зберігаємо ім'я в cookie на 7 днів
        setcookie("username", $name, time() + (7 * 24 * 60 * 60), "/");

        // Перезавантажуємо сторінку
        header("Location: index.php");
        exit();
    }
}

// Видалення cookie
if (isset($_GET["delete"])) {
    setcookie("username", "", time() - 3600, "/");
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з Cookie</title>
</head>
<body>

<h1>Робота з глобальним масивом $_COOKIE</h1>

<?php if (isset($_COOKIE["username"])): ?>

    <h2>Вітаємо, <?php echo htmlspecialchars($_COOKIE["username"]); ?>!</h2>

    <p>Ваше ім'я збережено в Cookie на 7 днів</p>

    <a href="index.php?delete=1">Видалити Cookie</a>

<?php else: ?>

    <form method="POST" action="index.php">
        <label>Введіть ваше ім'я:</label>
        <input type="text" name="name" required>

        <button type="submit">Зберегти</button>
    </form>

<?php endif; ?>

</body>
</html>
