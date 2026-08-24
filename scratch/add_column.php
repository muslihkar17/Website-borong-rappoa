<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306;dbname=db_borongrappoa', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec('ALTER TABLE `admins` ADD COLUMN `last_attempt_at` TIMESTAMP NULL AFTER `login_attempts`;');
    echo "SUCCESS: Column `last_attempt_at` added to MySQL `admins` table!";
} catch (Exception $e) {
    echo "NOTE: " . $e->getMessage();
}
