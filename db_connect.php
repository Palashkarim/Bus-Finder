<?php
$host = 'localhost';
$db = 'bus_khuji';
$user = 'root';
$pass = '';

try {
    // Connect to MySQL server (no specific DB) and ensure database exists
    $pdo = new PDO("mysql:host=$host", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // Connect to target database with utf8mb4 charset
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Ensure required tables exist
    $pdo->exec("CREATE TABLE IF NOT EXISTS `buses` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(255) NOT NULL,
        `stops` TEXT NOT NULL,
        `first_trip` VARCHAR(50) DEFAULT NULL,
        `last_trip` VARCHAR(50) DEFAULT NULL,
        `fare` VARCHAR(50) DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    // Migration: ensure `id` is AUTO_INCREMENT in case an older table exists without it
    try {
        $columnInfo = $pdo->query("SHOW COLUMNS FROM `buses` LIKE 'id'")->fetch();
        $extra = isset($columnInfo['Extra']) ? strtolower($columnInfo['Extra']) : '';
        if (strpos($extra, 'auto_increment') === false) {
            $pdo->exec("ALTER TABLE `buses` MODIFY `id` INT UNSIGNED NOT NULL AUTO_INCREMENT");
        }
    } catch (Throwable $t) {
        // Skip silently; app will surface errors on use if any
    }
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>