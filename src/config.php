<?php
// src/config.php - copied from root config.php for reorganized layout
$db_host = '127.0.0.1';
$db_name = 'dbenrollment';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

function h($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

?>
