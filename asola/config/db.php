<?php
/**
 * Database connection (PDO)
 * Update these values to match your local XAMPP/WAMP MySQL setup.
 */
$DB_HOST = 'localhost';
$DB_NAME = 'tsu_helpdesk';
$DB_USER = 'root';
$DB_PASS = '';       // default XAMPP root password is empty

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}
