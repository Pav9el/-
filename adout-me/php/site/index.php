<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мой PHP-сайт</title>
</head>
<body>
<?php
require_once __DIR__ . '/functions.php';

include __DIR__ . '/header.php';
?>

<h2>Проверка функций</h2>
<?php
echo 'Всего: ' . getTotal(1500, 3) . ' руб.<br>';
echo 'Со скидкой: ' . getDiscountPrice(4500) . ' руб.<br><br>';

echo greet("Павел") . "<br>";

$area = rectangleArea(8, 5);
echo "Площадь прямоугольника (8х5): " . $area . "<br><br>";
?>

<h2>Карточка товара</h2>
<?php
$product1 = array(
    'name' => 'Клавиатура',
    'category' => 'Аксессуары',
    'price' => 2500,
    'quantity' => 4
);

$product2 = array(
    'name' => 'Монитор',
    'category' => 'Экраны',
    'price' => 12000,
    'quantity' => 2
);

function printProduct($product) {
    echo 'Название: ' . $product['name'] . '<br>';
    echo 'Категория: ' . $product['category'] . '<br>';
    echo 'Цена: ' . $product['price'] . ' руб.<br>';
    echo 'Количество: ' . $product['quantity'] . ' шт.<br>';
    echo 'Итого: ' . getTotal($product['price'], $product['quantity']) . ' руб.<br>';
    echo '<hr>';
}

echo '<h3>Товар 1</h3>';
printProduct($product1);
echo '<h3>Товар 2</h3>';
printProduct($product2);
?>

<?php
include __DIR__ . '/footer.php';
?>
</body>
</html>