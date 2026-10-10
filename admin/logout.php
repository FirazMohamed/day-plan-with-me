<?php
session_start();
require '../config/db.php';
require '../classes/AdminAuth.php';

$auth = new AdminAuth($pdo);
$auth->logout();

header('Location: login.php');
exit;