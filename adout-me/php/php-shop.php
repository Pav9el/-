<?php

$studentName = "Балдашкин Павел и Мастеров Дмитрий";
$group = "ИС-2К-25";
$course = 2;
$city = "Чебоксары";

$product1 = "Смартфон";
$price1 = 25000;
$quantity1 = 2;
$discount1 = 10;
$total1 = $price1 * $quantity1;
$discountSum1 = $total1 * $discount1 / 100;
$final1 = $total1 - $discountSum1;

$product2 = "Наушники";
$price2 = 3500;
$quantity2 = 3;
$discount2 = 5;
$total2 = $price2 * $quantity2;
$discountSum2 = $total2 * $discount2 / 100;
$final2 = $total2 - $discountSum2;

$product3 = "Ноутбук";
$price3 = 65000;
$quantity3 = 1;
$discount3 = 15;
$total3 = $price3 * $quantity3;
$discountSum3 = $total3 * $discount3 / 100;
$final3 = $total3 - $discountSum3;

$inStock = true;
$rating = 4.7;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Витрина мини-магазина</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            color: #222;
        }
        .container { max-width: 1000px; margin: 0 auto; }
        h1, h2 { text-align: center; }
        .about, .product, .types {
            background: white;
            padding: 22px;
            margin: 18px 0;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.07);
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
        }
        .product { margin: 0; }
        .price { color: #147a42; font-size: 20px; font-weight: bold; }
        .old { color: #777; }
        .discount { color: #c0392b; }
        li { margin: 8px 0; }
        pre { white-space: pre-wrap; overflow-wrap: anywhere; }
    </style>
</head>
<body>
<div class="container">
    <h1>Витрина мини-магазина</h1>

    <section class="about">
        <h2>О разработчике</h2>
        <ul>
            <li>Имя: <?= htmlspecialchars($studentName) ?></li>
            <li>Группа: <?= htmlspecialchars($group) ?></li>
            <li>Курс: <?= $course ?></li>
            <li>Город: <?= htmlspecialchars($city) ?></li>
        </ul>
    </section>

    <h2>Карточки товаров</h2>
    <div class="products">
        <section class="product">
            <h3><?= htmlspecialchars($product1) ?></h3>
            <p>Цена за штуку: <?= number_format($price1, 0, ',', ' ') ?> руб.</p>
            <p>Количество: <?= $quantity1 ?></p>
            <p class="old">Стоимость без скидки: <?= number_format($total1, 0, ',', ' ') ?> руб.</p>
            <p class="discount">Скидка (<?= $discount1 ?>%): <?= number_format($discountSum1, 0, ',', ' ') ?> руб.</p>
            <p class="price">Итого: <?= number_format($final1, 0, ',', ' ') ?> руб.</p>
        </section>

        <section class="product">
            <h3><?= htmlspecialchars($product2) ?></h3>
            <p>Цена за штуку: <?= number_format($price2, 0, ',', ' ') ?> руб.</p>
            <p>Количество: <?= $quantity2 ?></p>
            <p class="old">Стоимость без скидки: <?= number_format($total2, 0, ',', ' ') ?> руб.</p>
            <p class="discount">Скидка (<?= $discount2 ?>%): <?= number_format($discountSum2, 0, ',', ' ') ?> руб.</p>
            <p class="price">Итого: <?= number_format($final2, 0, ',', ' ') ?> руб.</p>
        </section>

        <section class="product">
            <h3><?= htmlspecialchars($product3) ?></h3>
            <p>Цена за штуку: <?= number_format($price3, 0, ',', ' ') ?> руб.</p>
            <p>Количество: <?= $quantity3 ?></p>
            <p class="old">Стоимость без скидки: <?= number_format($total3, 0, ',', ' ') ?> руб.</p>
            <p class="discount">Скидка (<?= $discount3 ?>%): <?= number_format($discountSum3, 0, ',', ' ') ?> руб.</p>
            <p class="price">Итого: <?= number_format($final3, 0, ',', ' ') ?> руб.</p>
        </section>
    </div>

    <section class="types">
        <h2>Типы данных (var_dump)</h2>
        <pre><?php
        echo '$product1: '; var_dump($product1);
        echo '$price1: '; var_dump($price1);
        echo '$quantity1: '; var_dump($quantity1);
        echo '$discount1: '; var_dump($discount1);
        echo '$inStock: '; var_dump($inStock);
        echo '$rating: '; var_dump($rating);
        ?></pre>
    </section>
</div>
</body>
</html>
