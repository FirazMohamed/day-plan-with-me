<?php
//Database connection 
$host     = 'localhost';           
$dbname   = 'day_plan_with_me';    
$username = 'root';                
$password = '';                    

try {

    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Database connection failed: " . $e->getMessage());
}