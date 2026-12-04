
<?php
// Перевіряємо метод запиту
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: form.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Робота з SERVER</title>
</head>
<body>

<h1>Інформація про сервер та запит</h1>

<?php
echo "<p><b>IP-адреса клієнта:</b> " . $_SERVER["REMOTE_ADDR"] . "</p>";
echo "<p><b>Браузер:</b> " . htmlspecialchars($_SERVER["HTTP_USER_AGENT"]) . "</p>";
echo "<p><b>Назва скрипта:</b> " . $_SERVER["PHP_SELF"] . "</p>";
echo "<p><b>Метод запиту:</b> " . $_SERVER["REQUEST_METHOD"] . "</p>";
echo "<p><b>Шлях до файлу на сервері:</b> " . $_SERVER["SCRIPT_FILENAME"] . "</p>";
?>

</body>
</html>
