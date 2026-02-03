<?php
require_once 'config/db.php';
include 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<section class="auth-section">
    <div class="auth-card glass">
        <h2 class="auth-header font-outfit">Login</h2>
        
        <?php if($error): ?>
            <div style="background: rgba(255, 87, 34, 0.1); border-left: 4px solid var(--secondary); padding: 15px; border-radius: 10px; margin-bottom: 25px;">
                <p style="color: coral; font-size: 0.9rem; margin: 0;"><?php echo $error; ?></p>
            </div>
        <?php endif; ?>
 
        <form action="login.php" method="POST">
            <div class="auth-input-group">
                <input type="email" name="email" placeholder="Email" required class="auth-input">
            </div>
            <div class="auth-input-group" style="margin-bottom: 35px;">
                <input type="password" name="password" placeholder="Password" required class="auth-input">
            </div>
            <button type="submit" class="auth-btn btn btn-primary">
                Login
            </button>
        </form>
 
        <div class="auth-separator">
            <div class="line"></div>
            <span>OR</span>
            <div class="line"></div>
        </div>
 
        <button id="google-login" class="google-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-1 .67-2.28 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.67-.35-1.39-.35-2.09s.13-1.42.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            Continue with Google
        </button>
 
        <p class="auth-footer">
            Don't have an account? <a href="register.php">Sign Up</a>
        </p>
    </div>
</section>

<form id="fb-token-form" action="sync_auth.php" method="POST" style="display: none;">
    <input type="hidden" name="idToken" id="idToken">
    <input type="hidden" name="email" id="fbEmail">
    <input type="hidden" name="name" id="fbName">
</form>

<script>
    document.getElementById('google-login').addEventListener('click', async () => {
        try {
            const result = await window.fbSignIn(window.fbAuth, window.fbProvider);
            const user = result.user;
            
            // Sync with local session
            document.getElementById('idToken').value = await user.getIdToken();
            document.getElementById('fbEmail').value = user.email;
            document.getElementById('fbName').value = user.displayName;
            document.getElementById('fb-token-form').submit();
        } catch (error) {
            console.error("Firebase Login Error:", error);
            alert("Login failed: " + error.message);
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
