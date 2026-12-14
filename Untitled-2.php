<?php
$quantity = "4";
$price = "125.5";

if (is_numeric($quantity) && is_numeric($price)) {
    $total = (int)$quantity * (float)$price;
    echo $total . PHP_EOL;
} else {
    echo "Ошибка: введите числовые значения" . PHP_EOL;
}

$price = "дорого";

if (is_numeric($quantity) && is_numeric($price)) {
    $total = (int)$quantity * (float)$price;
    echo $total . PHP_EOL;
} else {
    echo "Ошибка: введите числовые значения" . PHP_EOL;
}