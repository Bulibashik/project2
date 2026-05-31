<?php
session_start();
require_once 'index.php'; // reuse existing validation/db logic

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status'=>'error','message'=>'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode(['status'=>'error','message'=>'Invalid JSON']);
    exit;
}

/*
 * Здесь нужно использовать существующие функции:
 * normalizeFormValues()
 * validateFormValues()
 * и код сохранения из index.php.
 * Ответ для нового пользователя:
 * {
 *   status, login, password, profile
 * }
 * Для авторизованного:
 * {
 *   status:"updated"
 * }
 */
echo json_encode(['status'=>'todo_integrated']);
