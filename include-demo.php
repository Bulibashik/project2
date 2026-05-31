<?php

$allowedPages = [
    'main',
    'profile',
    'admin'
];

$page = $_GET['page'] ?? 'main';

if (!in_array($page, $allowedPages, true)) {
    die('Access denied');
}

include __DIR__ . '/pages/' . $page . '.php';
