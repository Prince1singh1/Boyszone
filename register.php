<?php
require_once 'config/db.php';
include 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->fetch()) {
            $error = "User with this email or username already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $success = "Registration successful! You can now <a href='login.php'>Login</a>.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<section class="auth-section">
    <div class="auth-card glass">
        <h2 class="auth-header font-outfit">Register</h2>
        
        <?php if($error): ?>
            <div style="background: rgba(255, 87, 34, 0.1); border-left: 4px solid var(--secondary); padding: 15px; border-radius: 10px; margin-bottom: 25px;">
                <p style="color: coral; font-size: 0.9rem; margin: 0;"><?php echo $error; ?></p>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div style="background: rgba(0, 255, 136, 0.1); border-left: 4px solid #00ff88; padding: 15px; border-radius: 10px; margin-bottom: 25px;">
                <p style="color: #00ff88; font-size: 0.9rem; margin: 0;"><?php echo $success; ?></p>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="auth-input-group">
                <input type="text" name="username" placeholder="Username" required class="auth-input">
            </div>
            <div class="auth-input-group">
                <input type="email" name="email" placeholder="Email" required class="auth-input">
            </div>
            <div class="auth-input-group">
                <input type="password" name="password" placeholder="Password" required class="auth-input">
            </div>
            <div class="auth-input-group" style="margin-bottom: 35px;">
                <input type="password" name="confirm_password" placeholder="Confirm Password" required class="auth-input">
            </div>
            <button type="submit" class="auth-btn btn btn-primary">
                Sign Up
            </button>
        </form>
        <p class="auth-footer">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
