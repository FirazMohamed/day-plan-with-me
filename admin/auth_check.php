<?php
session_start();
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../classes/AdminAuth.php';

$auth = new AdminAuth($pdo);

if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit;
}