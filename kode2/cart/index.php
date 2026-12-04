<?php
session_start();

// Ініціалізація кошика
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Додавання товару
if (isset($_POST["product"])) {

    $product = $_POST["product"];

    $_SESSION["cart"][] = $product;

    // Отримуємо попередні покупки
    $previous = [];

    if (isset($_COOKIE["previous_purchases"])) {
        $previous = json_decode($_COOKIE["previous_purchases"], true) ?? [];
    }

    // Додаємо товар до попередніх покупок
    $previous[] = $product;

    // Зберігаємо покупки на 30 днів
    setcookie(
        "previous_purchases",
        json_encode($previous),
        time() + (30 * 24 * 60 * 60),
        "/"
    );

    header("Location: index.php");
    exit();
}

// Очищення поточного кошика
if (isset($_GET["clear"])) {
    $_SESSION["cart"] = [];

    header("Location: index.php");
    exit();
}

// Отримання попередніх покупок
$previous = [];

if (isset($_COOKIE["previous_purchases"])) {
    $previous = json_decode($_COOKIE["previous_purchases"], true) ?? [];
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Кошик покупок</title>
</head>
<body>

<h1>Магазин — кошик покупок</h1>
<h2>Додати товар</h2>

<form method="POST">
    <select name="product">
        <option value="Ноутбук">Ноутбук</option>
        <option value="Телефон">Телефон</option>
        <option value="Навушники">Навушники</option>
        <option value="Клавіатура">Клавіатура</option>
    </select>
    <button type="submit">Додати до кошика</button>
</form>

<h2>Поточний кошик (SESSION)</h2>

<?php if (!empty($_SESSION["cart"])): ?>

    <ul>
        <?php foreach ($_SESSION["cart"] as $item): ?>
            <li><?php echo htmlspecialchars($item); ?></li>
        <?php endforeach; ?>
    </ul>

<?php else: ?>

    <p>Кошик порожній</p>

<?php endif; ?>

<a href="index.php?clear=1">Очистити кошик</a>
<h2>Попередні покупки (COOKIE)</h2>

<?php if (!empty($previous)): ?>

    <ul>
        <?php foreach ($previous as $item): ?>
            <li><?php echo htmlspecialchars($item); ?></li>
        <?php endforeach; ?>
    </ul>

<?php else: ?>

    <p>Попередніх покупок поки немає/p>

<?php endif; ?>

</body>
</html>
