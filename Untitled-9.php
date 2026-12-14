<?php
$scores = ["Tom" => 4, "Alice" => 5, "Bob" => 3];

$byNames = $scores;
ksort($byNames, SORT_STRING);
print_r($byNames);

$byScores = $scores;
arsort($byScores, SORT_NUMERIC);
print_r($byScores);