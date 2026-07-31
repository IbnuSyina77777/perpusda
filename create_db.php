<?php

$host = '127.0.0.1';
$port = 3306;
$username = 'root';
$password = '';
$database = 'perpustakaan';

try {
    $pdo = new PDO("mysql:host=$host;port=$port", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database '$database' successfully created or already exists.\n";
} catch (PDOException $e) {
    die("Error creating database: " . $e->getMessage() . "\n");
}
