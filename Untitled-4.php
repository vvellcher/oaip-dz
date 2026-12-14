<?php
$values = ["100", "ошибка", 250, "75.5", null, -10];
$sum = 0;

foreach ($values as $value) {
    if (is_numeric($value)) {
        $sum += (float)$value;
    }
}

echo $sum . PHP_EOL;