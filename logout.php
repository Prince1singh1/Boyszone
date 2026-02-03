<?php
session_start();
session_unset();
session_destroy();
include 'includes/header.php';
?>

<section style="padding: 150px 5%; text-align: center; min-height: 60vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
    <div class="glass" style="padding: 40px; border-radius: 30px; border: 1px solid var(--glass-border);">
        <h2 style="margin-bottom: 20px;">Signing out...</h2>
        <div class="loader"></div>
    </div>
</section>

<script>
    window.addEventListener('load', async () => {
        if (window.fbSignOut && window.fbAuth) {
            try {
                await window.fbSignOut(window.fbAuth);
            } catch (e) {
                console.error("Firebase Signout Error:", e);
            }
        }
        window.location.href = 'index.php';
    });
</script>

<?php include 'includes/footer.php'; ?>
