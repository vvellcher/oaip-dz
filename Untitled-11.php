<?php
$prices = ["Хлеб" => "50", "Сок" => "ошибка", "Молоко" => "90.5", "Чай" => 120];
$valid = [];

foreach ($prices as $name => $price) {
    if (is_numeric($price) && (float)$price > 0) {
        $valid[$name] = (float)$price;
    }
}

asort($valid, SORT_NUMERIC);

foreach ($valid as $name => $price) {
    echo "$name: $price" . PHP_EOL;
}

echo count($valid) . PHP_EOL;