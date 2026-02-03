<?php
require_once 'config/db.php';
include 'includes/header.php';

$category = isset($_GET['category']) ? $_GET['category'] : '';

if ($category) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY created_at DESC");
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
}
$products = $stmt->fetchAll();
?>

<section style="padding: 180px 5% 80px;">
    <h1 style="font-size: 4rem; margin-bottom: 20px; letter-spacing: -2px;" class="reveal">
        <?php echo $category ? $category . "'s Collection" : "All Collections"; ?>
    </h1>
    <p style="color: var(--text-muted); margin-bottom: 60px; font-size: 1.1rem;" class="reveal">
        Browse our latest arrivals and find your perfect style.
    </p>

    <div class="product-grid">
        <?php foreach($products as $product): ?>
            <div class="product-card reveal">
                <a href="product_details.php?id=<?php echo $product['id']; ?>">
                    <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-img">
                </a>
                <a href="javascript:void(0)" class="quick-view-btn" 
                   data-id="<?php echo $product['id']; ?>"
                   data-name="<?php echo htmlspecialchars($product['name']); ?>"
                   data-price="<?php echo $product['price']; ?>"
                   data-image="uploads/<?php echo $product['image']; ?>"
                   data-category="<?php echo $product['category']; ?>"
                   data-desc="<?php echo htmlspecialchars($product['description']); ?>">
                    <i class="fas fa-eye"></i>
                </a>
                <div class="product-info">
                    <p style="color: var(--primary); font-size: 0.8rem; text-transform: uppercase; font-weight: 700; margin-bottom: 5px;"><?php echo $product['category']; ?></p>
                    <h3><a href="product_details.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a></h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 15px;">Size: <?php echo $product['size']; ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="product-price">$<?php echo $product['price']; ?></span>
                        <a href="cart.php?add=<?php echo $product['id']; ?>" class="add-to-cart">
                            <i class="fas fa-shopping-bag"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if(empty($products)): ?>
            <p style="grid-column: 1/-1; color: var(--text-muted); text-align: center; padding: 50px;">No products found in this category.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
