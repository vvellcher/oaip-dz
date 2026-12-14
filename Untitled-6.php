<?php
$languages = ["PHP", "JavaScript", "Python", "Java"];
echo count($languages) . PHP_EOL;

unset($languages[1]);
echo count($languages) . PHP_EOL;

foreach ($languages as $key => $value) {
    echo "$key: $value" . PHP_EOL;
}