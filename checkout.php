<?php
require_once 'config/db.php';
include 'includes/header.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit();
}

$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    $total_amount = 0;
    foreach($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    try {
        $pdo->beginTransaction();

        $latitude = $_POST['latitude'] ?? null;
        $longitude = $_POST['longitude'] ?? null;

        // 1. Insert Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, full_name, email, phone, address, latitude, longitude, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Pending')");
        $stmt->execute([$user_id, $full_name, $email, $phone, $address, $latitude, $longitude, $total_amount]);
        $order_id = $pdo->lastInsertId();

        // 2. Insert Order Items
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, size) VALUES (?, ?, ?, ?, ?)");
        foreach($_SESSION['cart'] as $key => $item) {
            $p_id = isset($item['product_id']) ? $item['product_id'] : $key; // Fallback if old session
            $size = isset($item['size']) ? $item['size'] : 'N/A';
            $stmt_item->execute([$order_id, $p_id, $item['quantity'], $item['price'], $size]);
        }

        $pdo->commit();
        unset($_SESSION['cart']);
        $success_msg = "Order placed successfully! Order ID: #" . $order_id;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error_msg = "Something went wrong. Please try again.";
    }
}

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
foreach($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<section style="padding: 180px 5% 100px;">
    <?php if($success_msg): ?>
        <div class="glass reveal" style="padding: 100px 5%; text-align: center; border-color: var(--primary); border-radius: 30px;">
            <i class="fas fa-check-circle" style="font-size: 4rem; color: #00ff88; margin-bottom: 30px;"></i>
            <h2 style="font-size: 3rem; margin-bottom: 20px;">Order Confirmed!</h2>
            <p style="color: var(--text-muted); font-size: 1.1rem;"><?php echo $success_msg; ?></p>
            <a href="index.php" class="btn btn-primary" style="margin-top: 40px; padding: 20px 40px;">Continue Shopping</a>
        </div>
    <?php else: ?>
        <h1 style="font-size: 4rem; margin-bottom: 20px; letter-spacing: -2px;" class="reveal">Checkout</h1>
        <p style="color: var(--text-muted); margin-bottom: 60px; font-size: 1.1rem;" class="reveal">Complete your order details below.</p>
        
        <div style="display: grid; grid-template-columns: 1fr 450px; gap: 40px; align-items: start;">
            <div class="reveal">
                <div class="glass" style="padding: 40px; border-radius: 30px; border: 1px solid var(--glass-border);">
                    <h3 style="margin-bottom: 35px; font-size: 1.8rem;">Shipping Details (COD)</h3>
                    <?php if($error_msg): ?>
                        <p style="color: var(--secondary); margin-bottom: 20px;"><?php echo $error_msg; ?></p>
                    <?php endif; ?>

                    <form action="checkout.php" method="POST">
                        <div style="margin-bottom: 25px;">
                            <input type="text" name="full_name" placeholder="Full Name" required style="width: 100%; padding: 15px; background: var(--glass); border: 1px solid var(--glass-border); border-radius: 12px; color: white;">
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
                            <input type="email" name="email" placeholder="Email Address" required style="width: 100%; padding: 15px; background: var(--glass); border: 1px solid var(--glass-border); border-radius: 12px; color: white;">
                            <input type="text" name="phone" placeholder="Phone Number" required style="width: 100%; padding: 15px; background: var(--glass); border: 1px solid var(--glass-border); border-radius: 12px; color: white;">
                        </div>
                        
                        <div style="margin-bottom: 25px;">
                            <h4 style="margin-bottom: 15px; font-size: 1rem; color: var(--text-muted);">Pin Your Location on Map</h4>
                            <div id="checkout-map" style="height: 300px; border-radius: 15px; border: 1px solid var(--glass-border); margin-bottom: 20px; z-index: 1;"></div>
                        </div>

                        <div style="margin-bottom: 35px;">
                            <textarea name="address" id="checkout-address" placeholder="Full Shipping Address" rows="4" required style="width: 100%; padding: 15px; background: var(--glass); border: 1px solid var(--glass-border); border-radius: 12px; color: white;"></textarea>
                            <input type="hidden" name="latitude" id="checkout-lat">
                            <input type="hidden" name="longitude" id="checkout-lng">
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 22px; font-size: 1.1rem; box-shadow: 0 15px 30px var(--primary-glow);">
                             Complete Order (Cash on Delivery)
                        </button>
                    </form>
                </div>
            </div>

            <div class="reveal">
                <div class="glass" style="padding: 40px; border-radius: 30px; border: 1px solid var(--glass-border); position: sticky; top: 120px;">
                    <h3 style="margin-bottom: 30px; font-size: 1.8rem;">Order Summary</h3>
                    <?php foreach($cart_items as $item): ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 1rem;">
                            <span style="color: var(--text-muted);"><?php echo $item['name']; ?> <small>x <?php echo $item['quantity']; ?></small></span>
                            <span style="font-weight: 600;">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <hr style="border: 0; border-top: 1px solid var(--glass-border); margin: 25px 0;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                        <span style="color: var(--text-muted);">Delivery</span>
                        <span style="color: #00ff88; font-weight: 600;">FREE</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 1.6rem; font-weight: 800; margin-top: 10px;">
                        <span>Total:</span>
                        <span style="color: var(--primary);">₹<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
