<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Self-healing database status update
try {
    $pdo->exec("ALTER TABLE orders MODIFY COLUMN status ENUM('Pending', 'Approved', 'Processing', 'Shipped', 'Delivered', 'Cancelled', 'Paid', 'Completed') DEFAULT 'Pending'");
} catch (Exception $e) {}

// Stats
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(total_amount) FROM orders")->fetchColumn();

// Enhanced Recent Orders Query
$recent_orders = $pdo->query("
    SELECT 
        o.*, 
        GROUP_CONCAT(CONCAT(p.name, ' (', p.size, ') x', oi.quantity) SEPARATOR '<br>') as items_summary
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN products p ON oi.product_id = p.id
    GROUP BY o.id
    ORDER BY o.created_at DESC 
    LIMIT 6
")->fetchAll();

// Recent Logins
try {
    $recent_logins = $pdo->query("SELECT * FROM login_logs ORDER BY login_time DESC LIMIT 10")->fetchAll();
} catch (Exception $e) {
    $recent_logins = [];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | BoysZone Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-layout { display: flex; min-height: 100vh; background: #050505; }
        .sidebar { width: 280px; background: #080808; padding: 40px 30px; border-right: 1px solid var(--glass-border); }
        .sidebar h2 { color: var(--primary); font-size: 1.5rem; margin-bottom: 50px; text-transform: uppercase; letter-spacing: 2px; }
        .sidebar ul { list-style: none; }
        .sidebar ul li { margin-bottom: 25px; }
        .sidebar ul li a { display: flex; align-items: center; gap: 15px; color: var(--text-muted); font-weight: 500; transition: var(--transition); }
        .sidebar ul li a:hover, .sidebar ul li a.active { color: var(--primary); transform: translateX(5px); }
        
        .main-content { flex: 1; padding: 60px 5%; overflow-y: auto; }
        .page-header { margin-bottom: 50px; }
        .page-header h1 { font-size: 2.8rem; letter-spacing: -2px; }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; margin-bottom: 60px; }
        .stat-card { padding: 40px; border-radius: 30px; border: 1px solid var(--glass-border); position: relative; overflow: hidden; }
        .stat-card i { position: absolute; right: -20px; bottom: -20px; font-size: 8rem; opacity: 0.05; color: var(--primary); }
        .stat-card p { color: var(--text-muted); text-transform: uppercase; font-size: 0.8rem; font-weight: 700; letter-spacing: 1px; }
        .stat-card h3 { font-size: 3rem; margin-top: 10px; color: var(--primary); }

        .table-glass { width: 100%; border-collapse: collapse; background: var(--glass); border-radius: 25px; overflow: hidden; border: 1px solid var(--glass-border); }
        .table-glass th { text-align: left; padding: 25px; background: rgba(255,255,255,0.03); color: var(--primary); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        .table-glass td { padding: 25px; border-bottom: 1px solid var(--glass-border); font-size: 0.95rem; }
        .status-badge { padding: 5px 15px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .status-pending { background: rgba(255, 215, 0, 0.1); color: var(--primary); }
        .status-shipped { background: rgba(0, 150, 255, 0.1); color: #0096ff; }
        .status-delivered { background: rgba(0, 255, 136, 0.1); color: #00ff88; }
        .status-cancelled { background: rgba(255, 50, 50, 0.1); color: #ff3232; }
        .status-paid { background: rgba(0, 242, 255, 0.1); color: #00f2ff; }
        .status-completed { background: rgba(138, 43, 226, 0.1); color: #8a2be2; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <div class="sidebar">
            <h2 class="font-outfit">BoysZone Admin</h2>
            <ul>
                <li><a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="manage-products.php"><i class="fas fa-boxes-stacked"></i> Manage Store</a></li>
                <li><a href="add-product.php"><i class="fas fa-plus-circle"></i> Bulk Add</a></li>
                <li style="margin-top: 50px;"><a href="logout.php"><i class="fas fa-power-off"></i> Sign Out</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="page-header">
                <p style="color: var(--primary); font-weight: 700; margin-bottom: 10px;">WELCOME BACK, ADMIN</p>
                <h1 class="font-outfit">Dashboard Analytics</h1>
            </div>

            <div class="stats-grid">
                <div class="glass stat-card">
                    <p>Total Inventory</p>
                    <h3 class="font-outfit"><?php echo $total_products; ?></h3>
                    <i class="fas fa-box"></i>
                </div>
                <div class="glass stat-card">
                    <p>Processed Orders</p>
                    <h3 class="font-outfit"><?php echo $total_orders; ?></h3>
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="glass stat-card">
                    <p>Gross Revenue</p>
                    <h3 class="font-outfit">₹<?php echo number_format($total_revenue, 2); ?></h3>
                    <i class="fas fa-indian-rupee-sign"></i>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 class="font-outfit" style="font-size: 1.8rem;">Recent Transactions</h2>
                <a href="#" style="color: var(--primary); font-size: 0.9rem;">View All Orders <i class="fas fa-arrow-right"></i></a>
            </div>

            <table class="table-glass">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th style="width: 250px;">Items & Size</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recent_orders as $order): ?>
                        <tr>
                            <td style="font-weight: 700;">
                                <a href="order-details.php?id=<?php echo $order['id']; ?>" style="color: var(--primary);">#<?php echo $order['id']; ?></a>
                            </td>
                            <td>
                                <div style="font-weight: 600;"><?php echo $order['full_name']; ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;">
                                    <i class="fas fa-phone-alt" style="font-size: 0.7rem;"></i> <?php echo $order['phone']; ?>
                                </div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px;">
                                    <i class="fas fa-map-marker-alt" style="font-size: 0.7rem;"></i> <?php echo $order['address']; ?>
                                </div>
                            </td>
                            <td style="font-size: 0.85rem; line-height: 1.4; color: var(--text-muted);">
                                <?php echo $order['items_summary'] ?: 'No items'; ?>
                            </td>
                            <td style="font-weight: 600;">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><span class="status-badge status-<?php echo strtolower($order['status']); ?>"><?php echo $order['status']; ?></span></td>
                            <td style="color: var(--text-muted);"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($recent_orders)): ?>
                        <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No transactions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div style="margin-top: 60px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 class="font-outfit" style="font-size: 1.8rem;">Customer Activity (Live Log)</h2>
                <div style="display: flex; align-items: center; gap: 10px; color: #00ff88; font-size: 0.9rem;">
                    <span style="width: 8px; height: 8px; background: #00ff88; border-radius: 50%; display: inline-block; animation: pulse 2s infinite;"></span>
                    Firebase Auth Connected
                </div>
            </div>

            <table class="table-glass" style="margin-bottom: 100px;">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>IP Address</th>
                        <th>Login Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recent_logins as $log): ?>
                        <tr>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($log['username']); ?></td>
                            <td style="color: var(--text-muted); font-family: monospace;"><?php echo $log['ip_address']; ?></td>
                            <td><?php echo date('M d, H:i', strtotime($log['login_time'])); ?></td>
                            <td><span style="color: #00ff88;"><i class="fas fa-circle" style="font-size: 0.5rem; margin-right: 5px;"></i> Online</span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($recent_logins)): ?>
                        <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No recent activity detected.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <style>
        @keyframes pulse {
            0% { transform: scale(0.95); opacity: 0.7; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.7; }
        }
    </style>
</body>
</html>
