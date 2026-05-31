<?php

$pdo = new PDO(
    'mysql:host=localhost;dbname=test;charset=utf8mb4',
    'root',
    ''
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        'SELECT * FROM users
         WHERE login = :login'
    );

    $stmt->execute([
        ':login' => $_POST['login']
    ]);

    echo 'SQL Injection не сработала';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>SQL Demo</title>
</head>
<body>

<form method="POST">
    <input type="text" name="login">
    <button type="submit">Проверить</button>
</form>

</body>
</html>
