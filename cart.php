<?php
require_once 'config/db.php';
include 'includes/header.php';

// Add to Cart Logic
if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    $size = isset($_GET['size']) ? $_GET['size'] : 'M'; // Default to M if not set (fallback)
    
    // Create a unique key for the item based on ID and Size
    $cartKey = $id . '-' . $size;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['quantity']++;
        } else {
            $_SESSION['cart'][$cartKey] = [
                'product_id' => $id,
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'size' => $size,
                'quantity' => 1
            ];
        }
    }
    header("Location: cart.php");
    exit();
}

// Remove Logic
if (isset($_GET['remove'])) {
    $key = $_GET['remove'];
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
    }
    header("Location: cart.php");
    exit();
}

// Update Quantity
if (isset($_POST['update_cart'])) {
    foreach($_POST['quantities'] as $key => $qty) {
        $qty = (int)$qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$key]);
        } else {
            if (isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['quantity'] = $qty;
            }
        }
    }
}

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
foreach($cart_items as $item) {
    // Ensure price and quantity are valid numbers
    $price = isset($item['price']) ? (float)$item['price'] : 0;
    $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
    $total += $price * $quantity;
}
?>

<section style="padding: 180px 5% 100px;">
    <div style="max-width: 1400px; margin: 0 auto;">
        <h1 style="font-size: 4rem; margin-bottom: 20px; letter-spacing: -2px;" class="reveal">Shopping Bag</h1>
        <p style="color: var(--text-muted); margin-bottom: 60px; font-size: 1.1rem;" class="reveal">Review your items and proceed to checkout.</p>

        <?php if(empty($cart_items)): ?>
            <div class="glass reveal" style="padding: 100px 5%; text-align: center; border-radius: 30px;">
                <i class="fas fa-shopping-bag" style="font-size: 4rem; color: var(--glass-border); margin-bottom: 30px;"></i>
                <h3 style="font-size: 2rem; margin-bottom: 20px;">Your bag is empty.</h3>
                <p style="color: var(--text-muted); margin-bottom: 40px;">Looks like you haven't added anything yet.</p>
                <a href="products.php" class="btn btn-primary" style="padding: 20px 40px;">Start Shopping</a>
            </div>
        <?php else: ?>
            <div style="display: grid; grid-template-columns: 1fr 400px; gap: 40px; align-items: start;">
                <!-- Cart Items -->
                <form action="cart.php" method="POST" id="cart-form">
                    <div class="reveal">
                        <?php foreach($cart_items as $key => $item): ?>
                            <div class="glass" style="display: grid; grid-template-columns: 120px 1fr auto; align-items: center; gap: 30px; padding: 30px; border-radius: 20px; margin-bottom: 20px; border: 1px solid var(--glass-border); transition: var(--transition);">
                                <img src="uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" style="width: 120px; height: 120px; object-fit: cover; border-radius: 15px;">
                                <div>
                                    <h3 style="font-size: 1.4rem; margin-bottom: 5px;"><?php echo $item['name']; ?></h3>
                                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 10px;">Size: <strong style="color: var(--primary);"><?php echo $item['size']; ?></strong></p>
                                    <p style="color: var(--primary); font-weight: 700; font-size: 1.2rem;">₹<?php echo $item['price']; ?></p>
                                    <div style="display: flex; align-items: center; gap: 15px; margin-top: 15px;">
                                        <span style="color: var(--text-muted); font-size: 0.9rem;">Qty:</span>
                                        <input type="number" name="quantities[<?php echo $key; ?>]" value="<?php echo $item['quantity']; ?>" min="1" 
                                               style="width: 70px; padding: 8px 12px; background: var(--glass); color: var(--text-main); border: 1px solid var(--glass-border); border-radius: 10px; font-weight: 600; text-align: center;">
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <p style="font-weight: 800; font-size: 1.4rem; margin-bottom: 15px;">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                                    <a href="?remove=<?php echo $key; ?>" style="color: var(--text-muted); transition: var(--transition);" onmouseover="this.style.color='var(--secondary)'" onmouseout="this.style.color='var(--text-muted)'">
                                        <i class="fas fa-trash-alt" style="font-size: 1.2rem;"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div style="margin-top: 30px; display: flex; gap: 20px;">
                            <button type="submit" name="update_cart" class="btn btn-outline" style="padding: 15px 30px;">Update Bag</button>
                            <a href="products.php" class="btn btn-primary" style="background: var(--glass); color: var(--text-main); border: 1px solid var(--glass-border); padding: 15px 30px;">Continue Shopping</a>
                        </div>
                    </div>
                </form>

                <!-- Summary Sidebar -->
                <div class="reveal">
                    <div class="glass" style="padding: 40px; border-radius: 30px; border: 1px solid var(--glass-border); position: sticky; top: 120px;">
                        <h3 style="font-size: 1.8rem; margin-bottom: 30px; letter-spacing: -0.5px;">Order Summary</h3>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                            <span style="color: var(--text-muted);">Subtotal</span>
                            <span style="font-weight: 600;">₹<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
                            <span style="color: var(--text-muted);">Shipping</span>
                            <span style="color: #00ff88; font-weight: 600;">FREE</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 30px; padding-top: 20px; border-top: 1px solid var(--glass-border);">
                            <span style="font-size: 1.4rem; font-weight: 700;">Total</span>
                            <span style="font-size: 1.8rem; font-weight: 900; color: var(--primary);">₹<?php echo number_format($total, 2); ?></span>
                        </div>

                        <a href="checkout.php" class="btn btn-primary" style="width: 100%; text-align: center; padding: 20px; font-size: 1.1rem; box-shadow: 0 15px 30px var(--primary-glow);">
                            Checkout Now <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
                        </a>

                        <div style="margin-top: 30px; text-align: center;">
                            <p style="font-size: 0.8rem; color: var(--text-muted);">
                                <i class="fas fa-shield-alt" style="margin-right: 5px;"></i> Secure encrypted checkout
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
