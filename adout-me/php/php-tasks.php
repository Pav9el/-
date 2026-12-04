<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>PHP: условия и циклы</title>
</head>
<body>
<h1>Практика PHP</h1>
<?php
  echo "PHP работает!";
?>

<h2>Задача 1. Проверка числа</h2>
<?php
$number = 15;

if ($number > 0) {
    echo "Число положительное<br>";
} elseif ($number < 0) {
    echo "Число отрицательное<br>";
} else {
    echo "Число равно нулю<br>";
}

if ($number == 0) {
    echo "Ноль не относится к чётным или нечётным числам.<br>";
} elseif ($number % 2 == 0) {

    echo "Число чётное<br>";
} else {

    echo "Число нечётное<br>";
}
?>

<h2>Задача 2. Оценка</h2>
<?php
$score = 50;
if ($score < 0 || $score > 100) {
    echo "Ошибка: баллы от 0 до 100";
} elseif ($score >= 90) {
    echo "Оценка: 5";
} elseif ($score >= 75) {
    echo "Оценка: 4";
} elseif ($score >= 60) {
    echo "Оценка: 3";
} else {
    echo "Оценка: 2";
}
?>

<h2>Задача 3. Циклы</h2>
<?php
echo "Числа от 1 до 20:<br>";
for ($i = 1; $i <= 20; $i++) {
    echo $i . " ";
}
echo "<br><br>";
echo "Обратный отсчёт:<br>";
$i = 5;
while ($i >= 1) {
    echo $i . "<br>";
    $i--;
}
$sum = 0;
for ($i = 1; $i <= 10; $i++) {
 $sum = $sum + $i;
}
echo "Сумма: " . $sum;
?>

<h2>Задача 4. Массивы</h2>
<?php
$subjects = array(
    "Математика",
    "Информатика",
    "Физика",
    "Истроия"
);
echo "Первый предмет:" . $subjects[0] . "<br>";
echo "Второй предмет:" . $subjects[1] . "<br>";
echo "Третий предмет:" . $subjects[2] . "<br>";
echo "Четвёртый предмет:" . $subjects[3] . "<br>";
echo "Количество предметов:" . count($subjects);
?>

<h2>Задача 5. Список предметов и оценки</h2>
<?php
$subjects = array(
    "Математика", "Информатика", "Физика", "История", "Химия"
);

$grades = array(5, 4, 3, 5, 4);

echo "<h3>Список предметов:</h3>";
echo "<ul>";
foreach ($subjects as $subject) {
    echo "<li>" . $subject . "</li>";
}
echo "</ul>";

echo "<h3>Оценки по предметам:</h3>";
echo "<ul>";
foreach ($grades as $grade) {
    echo "<li>Оценка: " . $grade . "</li>";
}
echo "</ul>";

$grades = array (5, 4, 3, 5, 4);
$sum = 0;
foreach ($grades as $grade) {
    $sum = $sum + $grade;
}
echo "Сумма оценок: " . $sum;
?>

<h2>Успеваемость студента</h2>
<?php
$student = "Павел";
$grades = array(5, 5, 4, 5, 5); 

echo "Студент: " . $student . "<br>";

echo "Оценки: " . implode(", ", $grades) . "<br>";

$count = count($grades);
echo "Количество оценок: " . $count . "<br>";

$sum = 0;
foreach ($grades as $grade) {
    $sum += $grade;
}
echo "Сумма оценок: " . $sum . "<br>";

$average = $sum / $count;
$formatted_average = number_format($average, 2, '.', '');
echo "Средний балл: " . $formatted_average . "<br>";

if ($average >= 3.5 && !in_array(2, $grades)) {
    echo "<b>Результат: Зачёт</b>";
} else {
    echo "<b>Результат: Незачёт</b>";
}
?>
</body>
</html>