<?php
// Завдання 1. Створення базового PHP-скрипта
echo "Hello, World!";
echo "<hr>";

// Завдання 2. Змінні та типи даних

$name = "Маша";       // Рядок
$age = 20;            // Ціле число
$average = 10.5;      // Число з плаваючою комою
$isStudent = true;    // Булеве значення

// Виведення значень змінних
echo "Ім'я: " . $name . "<br>";
echo "Вік: " . $age . "<br>";
echo "Середній бал: " . $average . "<br>";
echo "Студент: " . $isStudent . "<br>";

// Виведення типів змінних
var_dump($name);
echo "<br>";

var_dump($age);
echo "<br>";

var_dump($average);
echo "<br>";

var_dump($isStudent);

// Завдання 3. Конкатенація рядків

$firstName = "Маша";
$lastName = "Батюк";

// Об'єднання двох рядків
$fullName = $firstName . " " . $lastName;

// Виведення результату
echo "<hr>";
echo "Повне ім'я: " . $fullName . "<br>";

// Завдання 4. Умовні конструкції

$number = 15;

// Перевірка числа на парність
if ($number % 2 == 0) {
    echo "<hr>";
    echo "Число $number є парним";
} else {
    echo "<hr>";
    echo "Число $number є непарним";
}

// Завдання 5. Цикли

// Цикл for: виведення чисел від 1 до 10

echo "<hr>";
echo "Цикл for:<br>";

for ($i = 1; $i <= 10; $i++) {
    echo $i . "<br>";
}

// Цикл while: виведення чисел від 10 до 1

echo "<hr>";
echo "Цикл while:<br>";

$i = 10;

while ($i >= 1) {
    echo $i . "<br>";
    $i--;
}

// Завдання 6. Масиви

// Створення асоціативного масиву студента
$student = [
    "name" => "Маша",
    "surname" => "Батюк",
    "age" => 20,
    "specialty" => "Комп'ютерні мережі"
];

// Виведення інформації про студента
echo "<hr>";
echo "Інформація про студента:<br>";

echo "Ім'я: " . $student["name"] . "<br>";
echo "Прізвище: " . $student["surname"] . "<br>";
echo "Вік: " . $student["age"] . "<br>";
echo "Спеціальність: " . $student["specialty"] . "<br>";

// Додавання середнього бала до масиву
$student["average_grade"] = 10.5;

// Виведення оновленого масиву
echo "<hr>";
echo "Оновлений масив студента:<br>";

echo "<pre>";
print_r($student);
echo "</pre>";
?>