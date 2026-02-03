<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['status'])) {
    $new_status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $id]);
    $message = "Order status updated to $new_status!";
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found.");
}

// Fetch order items
$stmt = $pdo->prepare("SELECT oi.*, p.name as product_name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?php echo $id; ?> Details | BoysZone Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <style>
        body { background: #050505; color: white; }
        .admin-container { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: rgba(255,255,255,0.03); border-right: 1px solid var(--glass-border); padding: 40px 20px; }
        .main-content { flex: 1; padding: 60px; }
        .page-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 50px; }
        .details-grid { display: grid; grid-template-columns: 1fr 400px; gap: 40px; }
        .info-card { padding: 40px; border-radius: 30px; border: 1px solid var(--glass-border); margin-bottom: 40px; }
        .item-row { display: flex; align-items: center; gap: 20px; padding: 20px 0; border-bottom: 1px solid var(--glass-border); }
        .item-img { width: 80px; height: 80px; object-fit: cover; border-radius: 12px; }
        .map-container { height: 400px; border-radius: 20px; border: 1px solid var(--glass-border); overflow: hidden; }
        .status-badge { padding: 8px 16px; border-radius: 100px; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; }
        .status-pending { background: rgba(255, 193, 7, 0.2); color: #ffc107; }
        .status-approved { background: rgba(0, 255, 136, 0.2); color: #00ff88; }
        .status-shipped { background: rgba(13, 110, 253, 0.2); color: #0d6efd; }
        .status-delivered { background: rgba(25, 135, 84, 0.2); color: #198754; }
        .status-cancelled { background: rgba(220, 53, 69, 0.2); color: #dc3545; }
        .status-paid { background: rgba(0, 255, 136, 0.2); color: #00ff88; }
        .status-completed { background: rgba(176, 38, 255, 0.2); color: #b026ff; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <h2 class="font-outfit" style="margin-bottom: 40px; color: var(--primary);">BoysZone Admin</h2>
            <ul style="list-style: none; padding: 0;">
                <li style="margin-bottom: 20px;"><a href="dashboard.php" style="color: white; text-decoration: none;"><i class="fas fa-chart-line" style="margin-right: 10px;"></i> Dashboard</a></li>
                <li style="margin-bottom: 20px;"><a href="orders.php" style="color: white; text-decoration: none;"><i class="fas fa-shopping-cart" style="margin-right: 10px;"></i> Orders</a></li>
                <li style="margin-bottom: 20px;"><a href="manage-products.php" style="color: white; text-decoration: none;"><i class="fas fa-boxes-stacked" style="margin-right: 10px;"></i> Manage Store</a></li>
                <li style="margin-top: 50px;"><a href="logout.php" style="color: var(--secondary); text-decoration: none;"><i class="fas fa-power-off" style="margin-right: 10px;"></i> Sign Out</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="page-header">
                <div>
                    <p style="color: var(--primary); font-weight: 700; margin-bottom: 10px;">ORDER MANAGEMENT</p>
                    <h1 class="font-outfit">Order #<?php echo $id; ?> Details</h1>
                </div>
                <div style="display: flex; gap: 15px;">
                    <a href="orders.php" class="btn btn-outline" style="padding: 12px 25px;">Back to Orders</a>
                    <form method="POST" style="display: flex; gap: 10px;">
                        <select name="status" style="padding: 12px; background: var(--glass); border: 1px solid var(--glass-border); border-radius: 10px; color: white;">
                            <option value="Pending" <?php if($order['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                            <option value="Approved" <?php if($order['status'] == 'Approved') echo 'selected'; ?>>Approved</option>
                            <option value="Shipped" <?php if($order['status'] == 'Shipped') echo 'selected'; ?>>Shipped</option>
                            <option value="Delivered" <?php if($order['status'] == 'Delivered') echo 'selected'; ?>>Delivered</option>
                            <option value="Cancelled" <?php if($order['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                            <option value="Paid" <?php if($order['status'] == 'Paid') echo 'selected'; ?>>Paid</option>
                            <option value="Completed" <?php if($order['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                        </select>
                        <button type="submit" class="btn btn-primary" style="padding: 0 20px;">Update</button>
                    </form>
                </div>
            </div>

            <?php if(isset($message)): ?>
                <div class="glass" style="padding: 20px; border-radius: 15px; margin-bottom: 30px; border-color: var(--primary);">
                    <i class="fas fa-info-circle" style="margin-right: 10px;"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="details-grid">
                <div>
                    <!-- Order Items -->
                    <div class="glass info-card">
                        <h3>Purchased Items</h3>
                        <?php foreach($items as $item): ?>
                            <div class="item-row">
                                <img src="../uploads/<?php echo $item['image']; ?>" class="item-img">
                                <div style="flex: 1;">
                                    <h4 style="font-size: 1.1rem;"><?php echo $item['product_name']; ?></h4>
                                    <p style="color: var(--text-muted); font-size: 0.9rem;">Qty: <?php echo $item['quantity']; ?> @ ₹<?php echo number_format($item['price'], 2); ?></p>
                                </div>
                                <div style="font-weight: 700;">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                            </div>
                        <?php endforeach; ?>
                        <div style="display: flex; justify-content: space-between; padding-top: 25px; margin-top: 10px;">
                            <span style="font-size: 1.2rem; color: var(--text-muted);">Total Amount</span>
                            <span style="font-size: 1.8rem; font-weight: 800; color: var(--primary);">₹<?php echo number_format($order['total_amount'], 2); ?></span>
                        </div>
                    </div>

                    <!-- Delivery Map -->
                    <div class="glass info-card">
                        <h3>Geocoded Delivery Location</h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 15px;">The customer pinned this exact spot for delivery.</p>
                        <div id="order-map" class="map-container"></div>
                        <div style="margin-top: 20px; color: var(--text-muted); font-size: 0.85rem;">
                            <p><i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i> Coordinates: <?php echo $order['latitude']; ?>, <?php echo $order['longitude']; ?></p>
                        </div>
                    </div>
                </div>

                <div>
                    <!-- Customer Information -->
                    <div class="glass info-card" style="position: sticky; top: 30px;">
                        <h3>Customer Details</h3>
                        <div style="margin-bottom: 25px;">
                            <p style="text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); font-weight: 700; letter-spacing: 1px; margin-bottom: 5px;">User ID</p>
                            <p style="font-size: 1.1rem; font-weight: 600; color: var(--primary);">#<?php echo $order['user_id'] ?: 'Guest'; ?></p>
                        </div>
                        <div style="margin-bottom: 25px;">
                            <p style="text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); font-weight: 700; letter-spacing: 1px; margin-bottom: 5px;">Full Name</p>
                            <p style="font-size: 1.1rem; font-weight: 600;"><?php echo $order['full_name']; ?></p>
                        </div>
                        <div style="margin-bottom: 25px;">
                            <p style="text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); font-weight: 700; letter-spacing: 1px; margin-bottom: 5px;">Email Address</p>
                            <p style="font-size: 1.1rem; font-weight: 600;"><?php echo $order['email']; ?></p>
                        </div>
                        <div style="margin-bottom: 25px;">
                            <p style="text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); font-weight: 700; letter-spacing: 1px; margin-bottom: 5px;">Phone Number</p>
                            <p style="font-size: 1.1rem; font-weight: 600;"><?php echo $order['phone']; ?></p>
                        </div>
                        <div style="margin-bottom: 25px;">
                            <p style="text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); font-weight: 700; letter-spacing: 1px; margin-bottom: 5px;">Shipping Address</p>
                            <p style="font-size: 0.95rem; color: var(--text-muted); line-height: 1.6;"><?php echo $order['address']; ?></p>
                        </div>
                        <div style="margin-bottom: 25px;">
                            <p style="text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); font-weight: 700; letter-spacing: 1px; margin-bottom: 5px;">Payment Mode</p>
                            <p style="font-size: 1.1rem; font-weight: 600; color: #00ff88;">Cash on Delivery</p>
                        </div>
                        <div style="margin-bottom: 10px;">
                            <p style="text-transform: uppercase; font-size: 0.75rem; color: var(--text-muted); font-weight: 700; letter-spacing: 1px; margin-bottom: 5px;">Current Status</p>
                            <span class="status-badge status-<?php echo strtolower($order['status']); ?>"><?php echo $order['status']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const lat = <?php echo $order['latitude'] ?: '28.6139'; ?>;
        const lng = <?php echo $order['longitude'] ?: '77.2090'; ?>;

        const map = L.map('order-map').setView([lat, lng], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup('Delivery Point for Order #<?php echo $id; ?>')
            .openPopup();
    </script>
</body>
</html>
协同
