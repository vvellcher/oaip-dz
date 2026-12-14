<?php
$name = trim($_GET['name'] ?? '');
$city = trim($_GET['city'] ?? '');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Результат</title>
</head>
<body>
<?php if ($name === '' || $city === ''): ?>
    <p>Заполните имя и город</p>
    <a href="form.php">Вернуться к форме</a>
<?php else: ?>
    <p><?= htmlspecialchars($name) ?>, ваш город — <?= htmlspecialchars($city) ?></p>
<?php endif; ?>
</body>
</html>