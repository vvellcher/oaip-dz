<?php
function calculator($a, $b, $operation)
{
    switch ($operation) {
        case '+':
            return $a + $b;
        case '-':
            return $a - $b;
        case '*':
            return $a * $b;
        case '/':
            return $a / $b;
        case '**':
            return $a ** $b;
    }
    return null;
}

$result = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = trim($_POST['a'] ?? '');
    $b = trim($_POST['b'] ?? '');
    $operation = $_POST['operation'] ?? '';
    $supported = ['+', '-', '*', '/', '**'];

    if ($a === '' || $b === '' || !is_numeric($a) || !is_numeric($b)) {
        $error = 'Введите числа в оба поля';
    } elseif (!in_array($operation, $supported, true)) {
        $error = 'Неизвестная операция';
    } elseif ($operation === '/' && (float)$b === 0.0) {
        $error = 'Деление на ноль недопустимо';
    } else {
        $result = calculator((float)$a, (float)$b, $operation);
    }
}

require 'calculator_form.php';