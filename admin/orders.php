<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Fetch all orders
$orders = $pdo->query("
    SELECT 
        // Concatenate item details including product name, SIZE, and quantity
        GROUP_CONCAT(CONCAT(p.name, ' (Size: ', IFNULL(oi.size, 'N/A'), ') x', oi.quantity) SEPARATOR '<br>') as items_summary
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    LEFT JOIN products p ON oi.product_id = p.id
    GROUP BY o.id
    ORDER BY o.created_at DESC
")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders | BoysZone Admin</title>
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

        .table-glass { width: 100%; border-collapse: collapse; background: var(--glass); border-radius: 25px; overflow: hidden; border: 1px solid var(--glass-border); }
        .table-glass th { text-align: left; padding: 25px; background: rgba(255,255,255,0.03); color: var(--primary); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        .table-glass td { padding: 25px; border-bottom: 1px solid var(--glass-border); font-size: 0.95rem; color: white; }
        .status-badge { padding: 5px 15px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .status-pending { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
        .status-approved { background: rgba(0, 255, 136, 0.1); color: #00ff88; }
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
                <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="manage-products.php"><i class="fas fa-boxes-stacked"></i> Manage Store</a></li>
                <li><a href="add-product.php"><i class="fas fa-plus-circle"></i> Bulk Add</a></li>
                <li style="margin-top: 50px;"><a href="logout.php"><i class="fas fa-power-off"></i> Sign Out</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="page-header">
                <p style="color: var(--primary); font-weight: 700; margin-bottom: 10px;">SALES OVERVIEW</p>
                <h1 class="font-outfit">All Orders</h1>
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
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                        <tr>
                            <td style="font-weight: 700;">#<?php echo $order['id']; ?></td>
                            <td>
                                <div style="font-weight: 600;"><?php echo $order['full_name']; ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 4px;"><?php echo $order['phone']; ?></div>
                            </td>
                            <td style="font-size: 0.85rem; line-height: 1.4; color: var(--text-muted);">
                                <?php echo $order['items_summary'] ?: 'No items'; ?>
                            </td>
                            <td style="font-weight: 600;">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><span class="status-badge status-<?php echo strtolower($order['status']); ?>"><?php echo $order['status']; ?></span></td>
                            <td style="color: var(--text-muted);"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td>
                                <a href="order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-primary" style="padding: 8px 15px; font-size: 0.8rem;">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($orders)): ?>
                        <tr><td colspan="7" style="text-align: center; color: var(--text-muted); padding: 50px;">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
协同
