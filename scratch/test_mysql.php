<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS `db_borongrappoa` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;');
    echo "MYSQL_SUCCESS: Database `db_borongrappoa` is ready!";
} catch (Exception $e) {
    echo "MYSQL_ERROR: " . $e->getMessage();
}
