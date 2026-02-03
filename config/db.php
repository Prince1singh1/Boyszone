<?php
// config/db.php

// Environment Detection
$is_localhost = ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['SERVER_ADDR'] === '127.0.0.1');

if ($is_localhost) {
    // Local Settings (XAMPP)
    $host = 'localhost';
    $dbname = 'boyszone';
    $username = 'root';
    $password = '';
} else {
    // Production Settings (InfinityFree)
    $host = 'sql305.infinityfree.com';
    $dbname = 'if0_41060104_boyszone_db';
    $username = 'if0_41060104';
    $password = 'IbISwRQ7G5V';
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
