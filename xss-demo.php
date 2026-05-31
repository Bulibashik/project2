<?php

function escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$message = $_POST['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>XSS Demo</title>
</head>
<body>

<form method="POST">
    <input type="text" name="message">
    <button type="submit">Отправить</button>
</form>

<h3>Безопасный вывод:</h3>

<p><?= escape($message) ?></p>

</body>
</html>
