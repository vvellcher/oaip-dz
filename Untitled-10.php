<?php
$names = ["Анна", "Олег", "Мария", "Иван", "Елена"];
$shuffled = $names;
shuffle($shuffled);

print_r($names);
print_r($shuffled);

echo count($names) . PHP_EOL;
echo count($shuffled) . PHP_EOL;