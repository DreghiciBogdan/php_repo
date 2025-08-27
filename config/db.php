<?php
$host = "localhost";
$port = 3307;
$db   = "test_db";
$user = "root";
$pass = "root";

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}
