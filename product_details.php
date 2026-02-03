<?php
require_once 'config/db.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
}

if (!$product) {
    echo "<section style='padding: 200px 5%; text-align: center;'><h2>Product not found.</h2><a href='products.php' class='btn btn-primary'>Back to Shop</a></section>";
    include 'includes/footer.php';
    exit;
}

// Fetch related products
$stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt->execute([$product['category'], $id]);
$related_products = $stmt->fetchAll();
?>

<section class="product-details" style="padding: 200px 5% 100px;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 60px; max-width: 1400px; margin: 0 auto;">
        <!-- Product Image & Gallery -->
        <div class="reveal">
            <div style="position: relative; border-radius: 30px; overflow: hidden; border: 1px solid var(--glass-border); margin-bottom: 20px;">
                <img id="main-product-image" src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" style="width: 100%; height: auto; display: block; filter: brightness(0.9);">
                <div style="position: absolute; top: 20px; right: 20px;" class="glass">
                    <span style="padding: 10px 20px; display: inline-block; font-weight: 700; color: var(--primary);">New Arrival</span>
                </div>
            </div>
            
            <!-- Gallery Thumbnails -->
            <div style="display: flex; gap: 15px;">
                <div class="gallery-thumb active" onclick="updateMainImage(this, 'uploads/<?php echo $product['image']; ?>')">
                    <img src="uploads/<?php echo $product['image']; ?>" alt="Front View">
                </div>
                <?php if($product['image2']): ?>
                <div class="gallery-thumb" onclick="updateMainImage(this, 'uploads/<?php echo $product['image2']; ?>')">
                    <img src="uploads/<?php echo $product['image2']; ?>" alt="Side View">
                </div>
                <?php endif; ?>
                <?php if($product['image3']): ?>
                <div class="gallery-thumb" onclick="updateMainImage(this, 'uploads/<?php echo $product['image3']; ?>')">
                    <img src="uploads/<?php echo $product['image3']; ?>" alt="Back View">
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div class="reveal" style="padding: 20px 0;">
            <p style="color: var(--primary); font-size: 0.9rem; text-transform: uppercase; font-weight: 800; letter-spacing: 2px; margin-bottom: 15px;"><?php echo $product['category']; ?>'s Collection</p>
            <h1 style="font-size: 4rem; line-height: 1.1; margin-bottom: 25px; letter-spacing: -2px;"><?php echo $product['name']; ?></h1>
            <p class="product-price" style="font-size: 2.5rem; margin-bottom: 30px;">₹<?php echo $product['price']; ?></p>
            
            <div style="background: var(--glass); padding: 30px; border-radius: 20px; border: 1px solid var(--glass-border); margin-bottom: 40px;">
                <h4 style="margin-bottom: 15px; font-size: 1.1rem; color: var(--text-main);">Description</h4>
                <p style="color: var(--text-muted); line-height: 1.8;"><?php echo $product['description'] ?: 'No description available for this premium piece.'; ?></p>
            </div>

            <div style="margin-bottom: 40px;">
                <h4 style="margin-bottom: 15px; font-size: 1.1rem;">Select Size</h4>
                <div style="display: flex; gap: 15px;">
                    <?php 
                    $sizes = ($product['category'] == 'Kids') ? ['3-4Y', '5-6Y', '7-8Y', '9-10Y'] : ['S', 'M', 'L', 'XL'];
                    foreach($sizes as $size): 
                    ?>
                        <div class="glass size-box" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; cursor: pointer; border-radius: 12px; font-weight: 600; transition: var(--transition);">
                            <?php echo $size; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div style="display: flex; gap: 20px;">
                <a href="cart.php?add=<?php echo $product['id']; ?>" id="add-to-cart-btn" class="btn btn-primary" style="flex: 2; text-align: center; padding: 20px;">
                    <i class="fas fa-shopping-bag" style="margin-right: 10px;"></i> Add to Bag
                </a>
                <div class="glass" style="width: 65px; height: 65px; display: flex; align-items: center; justify-content: center; cursor: pointer; border-radius: 15px;">
                    <i class="far fa-heart" style="font-size: 1.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .gallery-thumb { 
        width: 100px; height: 100px; border-radius: 15px; overflow: hidden; border: 2px solid transparent; cursor: pointer; transition: var(--transition); opacity: 0.6;
    }
    .gallery-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .gallery-thumb.active { border-color: var(--primary); opacity: 1; }
    .gallery-thumb:hover { opacity: 1; transform: translateY(-3px); }
    
    .size-box:hover { border-color: var(--primary); color: var(--primary); }
</style>

<script>
    function updateMainImage(thumb, src) {
        const mainImg = document.getElementById('main-product-image');
        
        // Remove active class from all
        document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
        // Add to clicked
        thumb.classList.add('active');
        
        // GSAP Fade
        gsap.to(mainImg, { opacity: 0, duration: 0.2, onComplete: () => {
            mainImg.src = src;
            gsap.to(mainImg, { opacity: 1, duration: 0.2 });
        }});
    }
</script>

<!-- Related Products -->
<?php if($related_products): ?>
<section style="padding: 100px 5%; border-top: 1px solid var(--glass-border);">
    <div style="max-width: 1400px; margin: 0 auto;">
        <h2 class="reveal" style="font-size: 2.5rem; margin-bottom: 50px; letter-spacing: -1px;">You May Also Like</h2>
        <div class="product-grid">
            <?php foreach($related_products as $rp): ?>
                <div class="product-card reveal">
                    <a href="product_details.php?id=<?php echo $rp['id']; ?>">
                        <img src="uploads/<?php echo $rp['image']; ?>" alt="<?php echo $rp['name']; ?>" class="product-img">
                    </a>
                    <div class="product-info">
                        <p style="color: var(--primary); font-size: 0.8rem; text-transform: uppercase; font-weight: 700; margin-bottom: 5px;"><?php echo $rp['category']; ?></p>
                        <h3><?php echo $rp['name']; ?></h3>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                            <span class="product-price">₹<?php echo $rp['price']; ?></span>
                            <a href="cart.php?add=<?php echo $rp['id']; ?>" class="add-to-cart">
                                <i class="fas fa-shopping-bag"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
