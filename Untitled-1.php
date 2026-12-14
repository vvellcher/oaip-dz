<?php
$values = [25, "25", 25.5, true, null, [1, 2]];

foreach ($values as $value) {
    echo gettype($value) . PHP_EOL;
    var_dump($value);
    echo PHP_EOL;
}