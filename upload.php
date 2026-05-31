<?php

declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);

$allowedTypes = [
    'image/jpeg',
    'image/png'
];

$allowedExtensions = [
    'jpg',
    'jpeg',
    'png'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['file'])) {
        die('Файл не загружен');
    }

    if ($_FILES['file']['size'] > 2 * 1024 * 1024) {
        die('Файл слишком большой');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);

    $mime = finfo_file(
        $finfo,
        $_FILES['file']['tmp_name']
    );

    if (!in_array($mime, $allowedTypes, true)) {
        die('Недопустимый MIME type');
    }

    $extension = strtolower(
        pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION)
    );

    if (!in_array($extension, $allowedExtensions, true)) {
        die('Недопустимое расширение');
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

    $uploadDir = __DIR__ . '/uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    move_uploaded_file(
        $_FILES['file']['tmp_name'],
        $uploadDir . $fileName
    );

    echo 'Файл успешно загружен';
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Upload demo</title>
</head>
<body>

<h2>Безопасная загрузка файла</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="file">
    <button type="submit">Загрузить</button>
</form>

</body>
</html>
