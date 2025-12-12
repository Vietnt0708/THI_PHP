<?php
$host = '127.0.0.1';
$port = '3306';
$db   = 'v_store';
$user = 'root';
$pass = 'root'; // Nếu MAMP Windows dùng pass = root

$charset = 'utf8mb4';
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo "Kết nối Database thất bại: " . $e->getMessage();
    exit;
}
