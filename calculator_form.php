<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Калькулятор</title>
</head>
<body>
    <form method="POST" action="calculator.php">
        <label>Число A: <input type="text" name="a"></label><br>
        <label>Число B: <input type="text" name="b"></label><br>
        <label>Операция:
            <select name="operation">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
                <option value="**">**</option>
            </select>
        </label><br>
        <button type="submit">Вычислить</button>
    </form>

    <?php if (!empty($error)): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php elseif ($result !== ''): ?>
        <p>Результат: <?= htmlspecialchars((string)$result) ?></p>
    <?php endif; ?>
</body>
</html>