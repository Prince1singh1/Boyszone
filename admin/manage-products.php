<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Delete Logic
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image, image2, image3 FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $prod = $stmt->fetch();
    if ($prod) {
        if ($prod['image']) @unlink("../uploads/" . $prod['image']);
        if ($prod['image2']) @unlink("../uploads/" . $prod['image2']);
        if ($prod['image3']) @unlink("../uploads/" . $prod['image3']);
    }
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage-products.php");
    exit();
}

$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory | BoysZone Admin</title>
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
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px; }
        .page-header h1 { font-size: 2.8rem; letter-spacing: -2px; }

        .table-glass { width: 100%; border-collapse: collapse; background: var(--glass); border-radius: 25px; overflow: hidden; border: 1px solid var(--glass-border); }
        .table-glass th { text-align: left; padding: 25px; background: rgba(255,255,255,0.03); color: var(--primary); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
        .table-glass td { padding: 15px 25px; border-bottom: 1px solid var(--glass-border); vertical-align: middle; }
        
        .prod-img-stack { display: flex; gap: 5px; }
        .prod-img { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid var(--glass-border); background: #111; }
        .cat-tag { padding: 4px 12px; border-radius: 10px; font-size: 0.75rem; font-weight: 700; background: rgba(255,255,255,0.05); }
        
        .action-btns { display: flex; gap: 10px; }
        .btn-icon { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 10px; background: rgba(255,255,255,0.03); border: 1px solid var(--glass-border); transition: var(--transition); }
        .btn-icon:hover { background: var(--glass); color: var(--primary); transform: translateY(-2px); }
        .btn-delete:hover { color: var(--secondary); border-color: var(--secondary); }
    </style>
</head>
<body>
    <div class="admin-layout">
        <div class="sidebar">
            <h2 class="font-outfit">BoysZone Admin</h2>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="manage-products.php" class="active"><i class="fas fa-boxes-stacked"></i> Manage Store</a></li>
                <li><a href="add-product.php"><i class="fas fa-plus-circle"></i> Bulk Add</a></li>
                <li style="margin-top: 50px;"><a href="logout.php"><i class="fas fa-power-off"></i> Sign Out</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="page-header">
                <h1 class="font-outfit">Inventory Manager</h1>
                <a href="add-product.php" class="btn btn-primary"><i class="fas fa-plus" style="margin-right: 8px;"></i> Upload New</a>
            </div>

            <table class="table-glass">
                <thead>
                    <tr>
                        <th>Assets (Main/Side/Back)</th>
                        <th>Listing Details</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $p): ?>
                        <tr>
                            <td>
                                <div class="prod-img-stack">
                                    <img src="../uploads/<?php echo $p['image']; ?>" class="prod-img" title="Main Image">
                                    <?php if($p['image2']): ?>
                                        <img src="../uploads/<?php echo $p['image2']; ?>" class="prod-img" title="Side View">
                                    <?php endif; ?>
                                    <?php if($p['image3']): ?>
                                        <img src="../uploads/<?php echo $p['image3']; ?>" class="prod-img" title="Back View">
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 700; font-size: 1.1rem;"><?php echo $p['name']; ?></div>
                                <div style="color: var(--text-muted); font-size: 0.8rem;">Size: <?php echo $p['size']; ?></div>
                            </td>
                            <td><span class="cat-tag"><?php echo $p['category']; ?></span></td>
                            <td style="font-weight: 800; color: var(--primary);">₹<?php echo number_format($p['price'], 2); ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="../product_details.php?id=<?php echo $p['id']; ?>" target="_blank" class="btn-icon"><i class="fas fa-eye"></i></a>
                                    <a href="?delete=<?php echo $p['id']; ?>" class="btn-icon btn-delete" onclick="return confirm('Archive this item?')"><i class="fas fa-trash-alt"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($products)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 100px; color: var(--text-muted);">No inventory found. Start by adding products.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
