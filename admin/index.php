<?php
require_once '../config/db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid admin credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Access | BoysZone</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            background: radial-gradient(circle at center, #1a1a1a 0%, #000 100%);
            overflow: hidden;
        }
        .admin-login-card { 
            width: 450px; 
            padding: 60px; 
            border-radius: 40px;
            text-align: center;
            border: 1px solid var(--glass-border);
            animation: cardEntrance 1s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes cardEntrance {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .admin-icon {
            font-size: 3.5rem;
            background: var(--grad-primary);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="admin-login-card glass">
        <div class="admin-icon">
            <i class="fas fa-shield-halved"></i>
        </div>
        <h1 style="font-size: 2.5rem; margin-bottom: 10px; letter-spacing: -1px;">Admin Store</h1>
        <p style="color: var(--text-muted); margin-bottom: 40px;">Professional Dashboard Access</p>
        
        <?php if($error): ?>
            <div style="background: rgba(255, 62, 62, 0.1); border: 1px solid var(--secondary); padding: 15px; border-radius: 12px; margin-bottom: 25px; color: var(--secondary); font-size: 0.9rem;">
                <i class="fas fa-exclamation-circle" style="margin-right: 8px;"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div style="margin-bottom: 20px; position: relative;">
                <input type="text" name="username" placeholder="Admin Username" required style="width: 100%; padding: 18px 20px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 15px; color: white; font-size: 1rem; transition: var(--transition);">
            </div>
            <div style="margin-bottom: 35px; position: relative;">
                <input type="password" name="password" placeholder="Secure Password" required style="width: 100%; padding: 18px 20px; background: rgba(255,255,255,0.05); border: 1px solid var(--glass-border); border-radius: 15px; color: white; font-size: 1rem; transition: var(--transition);">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 20px; font-size: 1.1rem; box-shadow: 0 15px 30px var(--primary-glow);">
                Authenticate Access <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
            </button>
        </form>
        
        <div style="margin-top: 40px;">
            <a href="../index.php" style="color: var(--text-muted); font-size: 0.9rem; transition: var(--transition);">
                <i class="fas fa-arrow-left" style="margin-right: 5px;"></i> Back to Store
            </a>
        </div>
    </div>
</body>
</html>
