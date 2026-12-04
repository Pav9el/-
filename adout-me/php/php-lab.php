<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Основы PHP</title>
</head>
<body>

    <h2>Лабораторная работа по PHP</h2>

    <?php
    echo "<p>Я изучаю PHP</p>";
    echo "<p>Меня зовут: Балдашкин Павел и Мастреов Дмитрий</p>";
    echo "<p>Группа: ИС-2К-25</p>";
    ?>

<h2>Задача 2. Переменные</h2>

<?php

$name = "Павел и Дмитрий";
$group = "ИС-2к-25";
$age = 17;
$city = "Чебоксары";

echo "Имя: " . $name . "<br>";
echo "Группа: " . $group . "<br>";
echo "Возраст: " . $age . "<br>";
echo "Город: " . $city;

?>

<h2>Задача 3. Арифметика</h2>

<?php
$a = 30;
$b = 6;

echo "Сложение: " . ($a + $b) . "<br>";
echo "Вычитание: " . ($a - $b) . "<br>";
echo "Умножение: " . ($a * $b) . "<br>";
echo "Деление: " . ($a / $b) . "<br>";

echo "Остаток от деления: " . ($a % $b) . "<br>";

$area = $a * $b;
$perimeter = 2 * ($a + $b);

echo "Площадь прямоугольника (со сторонами $a и $b): " . $area . "<br>";
echo "Периметр прямоугольника (со сторонами $a и $b): " . $perimeter . "<br>";

?>

<h2>Задача 4. Типы данных</h2>

<?php
$name = "Анна";
$age = 18;
$average = 4.5;
$isStudent = true;

var_dump($name);
echo "<br>";

var_dump($age);
echo "<br>";

var_dump($average);
echo "<br>";

var_dump($isStudent);
?>

<h2>Информация о товаре</h2>

<?php

$product = "Клавиатура";
$price = 2500;
$quantity = 3;

$total_cost = $price * $quantity;
$discounted_cost = $total_cost * 0.9; 

echo "<p>Название товара: " . $product . "</p>";
echo "<p>Цена за одну штуку: " . $price . " рублей</p>";
echo "<p>Количество товаров: " . $quantity . " шт.</p>";
echo "<p>Общая стоимость: " . $total_cost . " рублей.</p>";
echo "<p>Стоимость со скидкой: " . $discounted_cost . " рублей.</p>";
?>

</body>
</html>