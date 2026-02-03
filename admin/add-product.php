<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$message = '';
$message_type = 'success';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['names'])) {
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, size, image, image2, image3) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        $count = count($_POST['names']);
        $success_count = 0;
        
        for ($i = 0; $i < $count; $i++) {
            $name = $_POST['names'][$i];
            $description = $_POST['descriptions'][$i];
            $price = $_POST['prices'][$i];
            $category = $_POST['categories'][$i];
            $size = $_POST['sizes'][$i];
            
            $images = [];
            for ($img_idx = 1; $img_idx <= 3; $img_idx++) {
                $file_key = "images" . ($img_idx == 1 ? "" : $img_idx);
                $img_name = '';
                if (isset($_FILES[$file_key]['name'][$i]) && $_FILES[$file_key]['error'][$i] == 0) {
                    $target_dir = "../uploads/";
                    $file_extension = strtolower(pathinfo($_FILES[$file_key]["name"][$i], PATHINFO_EXTENSION));
                    $img_name = time() . "_" . uniqid() . "_$img_idx." . $file_extension;
                    move_uploaded_file($_FILES[$file_key]["tmp_name"][$i], $target_dir . $img_name);
                }
                $images[] = $img_name;
            }

            if ($stmt->execute([$name, $description, $price, $category, $size, $images[0], $images[1], $images[2]])) {
                $success_count++;
            }
        }
        
        $pdo->commit();
        $message = "Successfully added $success_count products!";
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $message = "Error: " . $e->getMessage();
        $message_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bulk Add Products | BoysZone Admin</title>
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
        .page-header h1 { font-size: 2.5rem; letter-spacing: -1px; }

        .product-row { 
            display: grid; 
            grid-template-columns: 2fr 3fr 1fr 1fr 1fr 3fr 50px; 
            gap: 15px; 
            padding: 25px; 
            border-bottom: 1px solid var(--glass-border);
            align-items: center;
        }
        .row-header { font-weight: 700; color: var(--primary); font-size: 0.8rem; text-transform: uppercase; border-bottom: 2px solid var(--glass-border); padding-bottom: 10px; margin-bottom: 0; }
        
        input, select, textarea { 
            width: 100%; padding: 12px; background: rgba(255,255,255,0.03); 
            border: 1px solid var(--glass-border); border-radius: 10px; color: white; font-size: 0.9rem;
        }
        input:focus { border-color: var(--primary); outline: none; }

        .remove-row { color: var(--secondary); cursor: pointer; text-align: center; font-size: 1.2rem; }
        .add-more-btn { 
            margin: 30px 0; background: var(--glass); border: 1px dashed var(--glass-border); 
            width: 100%; padding: 20px; border-radius: 15px; color: var(--text-muted); 
            cursor: pointer; transition: var(--transition);
        }
        .add-more-btn:hover { border-color: var(--primary); color: var(--primary); background: rgba(255,215,0,0.05); }

        .image-uploads { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; }
        .image-uploads input { font-size: 0.7rem; padding: 8px; }
        .image-uploads label { font-size: 0.6rem; color: var(--text-muted); display: block; margin-bottom: 4px; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <div class="sidebar">
            <h2 class="font-outfit">BoysZone Admin</h2>
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                <li><a href="manage-products.php"><i class="fas fa-boxes-stacked"></i> Manage Store</a></li>
                <li><a href="add-product.php" class="active"><i class="fas fa-plus-circle"></i> Bulk Add</a></li>
                <li style="margin-top: 50px;"><a href="logout.php"><i class="fas fa-power-off"></i> Sign Out</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="page-header">
                <h1 class="font-outfit">Inventory Batch Upload</h1>
                <div style="display: flex; gap: 15px;">
                    <a href="manage-products.php" class="btn btn-outline" style="padding: 10px 20px;">Cancel</a>
                    <button type="submit" form="bulk-form" class="btn btn-primary" style="padding: 10px 30px;">Save All Products</button>
                </div>
            </div>

            <?php if($message): ?>
                <div class="glass" style="padding: 20px; border-radius: 15px; margin-bottom: 30px; border-color: <?php echo $message_type == 'success' ? 'var(--primary)' : 'var(--secondary)'; ?>;">
                    <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-times-circle'; ?>" style="margin-right: 10px;"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form id="bulk-form" action="add-product.php" method="POST" enctype="multipart/form-data">
                <div class="glass" style="border-radius: 25px; overflow: hidden; border: 1px solid var(--glass-border);">
                    <div class="product-row row-header">
                        <div>Product Name</div>
                        <div>Description</div>
                        <div>Price</div>
                        <div>Category</div>
                        <div>Size</div>
                        <div>Product Images (Main / Side / Back)</div>
                        <div></div>
                    </div>
                    <div id="row-container">
                        <div class="product-row">
                            <input type="text" name="names[]" placeholder="Name" required>
                            <textarea name="descriptions[]" placeholder="Description" rows="1"></textarea>
                            <input type="number" step="0.01" name="prices[]" placeholder="0.00" required>
                            <select name="categories[]">
                                <option value="Men">Men</option>
                                <option value="Kids">Kids</option>
                            </select>
                            <input type="text" name="sizes[]" placeholder="S, M, L...">
                            <div class="image-uploads">
                                <div><label>Main</label><input type="file" name="images[]" accept="image/*" required></div>
                                <div><label>Side</label><input type="file" name="images2[]" accept="image/*"></div>
                                <div><label>Back</label><input type="file" name="images3[]" accept="image/*"></div>
                            </div>
                            <div class="remove-row"><i class="fas fa-times"></i></div>
                        </div>
                    </div>
                </div>
                
                <button type="button" class="add-more-btn" id="add-row">
                    <i class="fas fa-plus" style="margin-right: 8px;"></i> Click to add another product row
                </button>

                <div style="text-align: right;">
                    <button type="submit" class="btn btn-primary" style="padding: 18px 50px; font-size: 1rem;">
                        <i class="fas fa-cloud-upload-alt" style="margin-right: 10px;"></i> Finalize & Publish Batch
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('add-row').addEventListener('click', () => {
            const container = document.getElementById('row-container');
            const newRow = container.firstElementChild.cloneNode(true);
            
            // Clear inputs
            newRow.querySelectorAll('input, textarea').forEach(input => input.value = '');
            newRow.querySelector('select').selectedIndex = 0;
            
            container.appendChild(newRow);
            
            // Re-attach delete event
            newRow.querySelector('.remove-row').onclick = function() {
                if(container.children.length > 1) this.parentElement.remove();
            };
        });

        // Initialize first row delete
        document.querySelector('.remove-row').onclick = function() {
            const container = document.getElementById('row-container');
            if(container.children.length > 1) this.parentElement.remove();
        };
    </script>
</body>
</html>
协同
