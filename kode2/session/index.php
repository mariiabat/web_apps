
<?php
// Запускаємо сесію
session_start();

// Обробка виходу
if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();

    header("Location: index.php");
    exit();
}

// Перевірка форми авторизації
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = $_POST["login"];
    $password = $_POST["password"];

    // Перевірка логіну та паролю
    if ($login == "admin" && $password == "12345") {

        // Зберігаємо дані користувача в сесії
        $_SESSION["username"] = $login;

        header("Location: index.php");
        exit();

    } else {
        $error = "Неправильний логін або пароль!";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з Session</title>
</head>
<body>

<h1>Робота з глобальним масивом $_SESSION</h1>

<?php if (isset($_SESSION["username"])): ?>

    <h2>Вітаємо, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>

    <p>Ви успішно увійшли в систему</p>

    <a href="index.php?logout=1">Вихід</a>

<?php else: ?>

    <form method="POST" action="index.php">

        <p>
            <label>Логін:</label>
            <input type="text" name="login" required>
        </p>

        <p>
            <label>Пароль:</label>
            <input type="password" name="password" required>
        </p>

        <button type="submit">Увійти</button>

    </form>

    <?php if (isset($error)): ?>
        <p style="color: red;">
            <?php echo $error; ?>
        </p>
    <?php endif; ?>

<?php endif; ?>

</body>
</html>
