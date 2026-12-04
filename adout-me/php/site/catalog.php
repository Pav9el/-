<?php
require_once __DIR__ . '/functions.php';
include __DIR__ . '/header.php';
?>

<h2>Каталог</h2>

<?php
$products = array(
    array('name' => 'Мышь', 'price' => 1200, 'quantity' => 2),
    array('name' => 'Клавиатура', 'price' => 2500, 'quantity' => 3),
    array('name' => 'Коврик', 'price' => 500, 'quantity' => 4),
    array('name' => 'Наушники', 'price' => 3500, 'quantity' => 1)
);

$grandTotal = 0;
foreach ($products as $product) { 
    $grandTotal += getTotal($product['price'], $product['quantity']);
}

foreach ($products as $product) {
    echo '<h3>' . htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') . '</h3>';

    echo '<p>Цена: ' . $product['price'] . ' руб.</p>';
    echo '<p>Количество: ' . $product['quantity'] . ' шт.</p>';
    
    $itemTotal = getTotal($product['price'], $product['quantity']);
    echo '<p>Итого: ' . $itemTotal . ' руб.</p>';
    
    $itemDiscountTotal = getDiscountPrice(getTotal($product['price'], $product['quantity']));
    echo '<p>Со скидкой 10%: ' . $itemDiscountTotal . ' руб.</p>';
}
?>

<h3>Общая стоимость каталога: <?php echo $grandTotal; ?> руб.</h3>

<?php include __DIR__ . '/footer.php'; ?>