<?php
require_once 'config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['idToken'])) {
    $email = $_POST['email'];
    $name = $_POST['name'];
    $idToken = $_POST['idToken']; // In a production app, you should verify this token on the server

    try {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            // Create user if they don't exist
            $username = strtolower(str_replace(' ', '_', $name)) . rand(100, 999);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, 'FIREBASE_AUTH']);
            $user_id = $pdo->lastInsertId();
            $user_name = $username;
        } else {
            $user_id = $user['id'];
            $user_name = $user['username'];
        }

        // Set sessions
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $user_name;
        $_SESSION['login_type'] = 'Firebase';

        // Track login in a hypothetical login_logs table (or just update users)
        // Let's ensure the table exists first
        $pdo->exec("CREATE TABLE IF NOT EXISTS login_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            username VARCHAR(255),
            login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            ip_address VARCHAR(45)
        )");

        $stmt = $pdo->prepare("INSERT INTO login_logs (user_id, username, ip_address) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $user_name, $_SERVER['REMOTE_ADDR']]);

        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        die("Sync failed: " . $e->getMessage());
    }
}
?>
