
<?php

date_default_timezone_set('Europe/Kyiv');

session_start();

$timeout = 300; // 5 хвилин

$expired = false;

// Перевіряємо час останньої активності
if (isset($_SESSION['last_activity'])) {

    $inactive_time = time() - $_SESSION['last_activity'];

    if ($inactive_time >= $timeout) {

        // Завершуємо сесію
        $_SESSION = [];

        session_destroy();

        // Створюємо нову сесію
        session_start();

        $expired = true;
    }
}

// Оновлюємо час активності
$_SESSION['last_activity'] = time();

// Лічильник відвідувань
if (!isset($_SESSION['visits'])) {
    $_SESSION['visits'] = 1;
} else {
    $_SESSION['visits']++;
}

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Контроль активності сесії</title>
</head>
<body>

<h1>Контроль часу активності сесії</h1>

<?php if ($expired): ?>

    <h2 style="color:red;">Сесію завершено!</h2>
    <p>Ви були неактивні більше 5 хвилин.</p>

<?php else: ?>

    <h2 style="color:green;">Сесія активна!</h2>

<?php endif; ?>

<p>Кількість відвідувань: <?php echo $_SESSION['visits']; ?></p>

<p>Остання активність:
<?php echo date('H:i:s', $_SESSION['last_activity']); ?></p>

<p>Час завершення неактивності: 5 хвилин.</p>

</body>
</html>
