<?php
$prices = [450, 100, 700, 250, 50];

$ascending = $prices;
sort($ascending, SORT_NUMERIC);

$descending = $prices;
rsort($descending, SORT_NUMERIC);

print_r($ascending);
print_r($descending);
print_r($prices);