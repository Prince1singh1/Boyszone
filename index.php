<?php
require_once 'config/db.php';
include 'includes/header.php';

// Fetch some featured products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
$featured_products = $stmt->fetchAll();
?>

<!-- Hero Section -->
<section class="premium-hero">
    <div class="hero-content" data-aos="zoom-out">
        <div class="hero-brand" data-aos="fade-down" data-aos-delay="200">
            <h1 class="font-outfit">Boys<i class="fas fa-star" style="font-size: 0.4em; vertical-align: middle; margin: 0 10px; color: var(--primary); text-shadow: 0 0 20px var(--primary-glow);"></i>Zone</h1>
            <p class="subtitle">Men's & Kids' Wear</p>
        </div>
        <div class="hero-slogan" data-aos="fade-up" data-aos-delay="400">
            <h2>Style for <span>Men.</span></h2>
            <h3>Comfort for <span>Kids.</span></h3>
        </div>
        <div class="hero-btn-group" data-aos="fade-up" data-aos-delay="600">
            <a href="products.php?category=Men" class="btn btn-hero-men">Shop Men</a>
            <a href="products.php?category=Kids" class="btn btn-hero-kids">Shop Kids</a>
        </div>
    </div>
</section>

<!-- Collection Navigation -->
<section style="padding: 100px 5% 0; text-align: center;">
    <div style="display: flex; justify-content: center; gap: 30px;" class="reveal">
        <a href="products.php?category=Men" class="glass" style="padding: 40px; border-radius: 30px; flex: 1; max-width: 400px; text-align: center; transition: var(--transition);">
            <i class="fas fa-user-tie" style="font-size: 3rem; color: var(--primary); margin-bottom: 20px;"></i>
            <h3>Men's Wear</h3>
            <p style="color: var(--text-muted);">Premium collection for gentlemen.</p>
        </a>
        <a href="products.php?category=Kids" class="glass" style="padding: 40px; border-radius: 30px; flex: 1; max-width: 400px; text-align: center; transition: var(--transition);">
            <i class="fas fa-child" style="font-size: 3rem; color: var(--primary); margin-bottom: 20px;"></i>
            <h3>Kids' Wear</h3>
            <p style="color: var(--text-muted);">Comfy styles for little ones.</p>
        </a>
    </div>
</section>

<!-- Featured Collection -->
<section style="padding: 100px 5%; text-align: center;">
    <h2 style="font-size: 3.5rem; margin-bottom: 20px; letter-spacing: -1px;" class="reveal">Featured Collection</h2>
    <p style="color: var(--text-muted); margin-bottom: 60px; font-size: 1.1rem;" class="reveal">Handpicked styles for the season.</p>
    
    <div class="product-grid">
        <?php foreach($featured_products as $product): ?>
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
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                        <span class="product-price">₹<?php echo $product['price']; ?></span>
                        <a href="cart.php?add=<?php echo $product['id']; ?>" class="add-to-cart">
                            <i class="fas fa-shopping-bag"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if(empty($featured_products)): ?>
            <p style="grid-column: 1/-1; color: var(--text-muted);">No products yet. Visit Admin to add some!</p>
        <?php endif; ?>
    </div>
</section>

<!-- Why Choose Us -->
<section style="background: var(--card-bg); padding: 100px 5%; display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 50px; margin-top: 50px; border-top: 1px solid var(--glass-border);">
    <div style="text-align: center;" class="reveal">
        <div style="width: 80px; height: 80px; background: var(--glass); display: flex; align-items: center; justify-content: center; border-radius: 20px; margin: 0 auto 25px; border: 1px solid var(--glass-border);">
            <i class="fas fa-shipping-fast" style="font-size: 2rem; color: var(--primary);"></i>
        </div>
        <h3 style="font-size: 1.4rem; margin-bottom: 10px;">Fast Delivery</h3>
        <p style="color: var(--text-muted);">Quick and secure shipping to your doorstep.</p>
    </div>
    <div style="text-align: center;" class="reveal">
        <div style="width: 80px; height: 80px; background: var(--glass); display: flex; align-items: center; justify-content: center; border-radius: 20px; margin: 0 auto 25px; border: 1px solid var(--glass-border);">
            <i class="fas fa-shield-alt" style="font-size: 2rem; color: var(--primary);"></i>
        </div>
        <h3 style="font-size: 1.4rem; margin-bottom: 10px;">Secure Payment</h3>
        <p style="color: var(--text-muted);">100% safe transactions with COD options.</p>
    </div>
    <div style="text-align: center;" class="reveal">
        <div style="width: 80px; height: 80px; background: var(--glass); display: flex; align-items: center; justify-content: center; border-radius: 20px; margin: 0 auto 25px; border: 1px solid var(--glass-border);">
            <i class="fas fa-crown" style="font-size: 2.2rem; color: var(--primary);"></i>
        </div>
        <h3 style="font-size: 1.4rem; margin-bottom: 10px;">Premium Quality</h3>
        <p style="color: var(--text-muted);">Crafted with the finest fabrics for ultimate style and comfort.</p>
    </div>
</section>

<!-- Testimonials -->
<section style="padding: 100px 5%; text-align: center; border-top: 1px solid var(--glass-border);">
    <h2 style="font-size: 3rem; margin-bottom: 60px; letter-spacing: -1px;" class="reveal">What Our Customers Say</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
        <div class="glass reveal" style="padding: 40px; border-radius: 25px; text-align: left;">
            <div style="display: flex; gap: 5px; color: var(--primary); margin-bottom: 20px;">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <p style="color: var(--text-muted); font-style: italic; margin-bottom: 25px;">"The quality of the leather jacket I bought is simply outstanding. Worth every penny!"</p>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 50px; height: 50px; background: var(--glass-border); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">JD</div>
                <div>
                    <h4 style="font-size: 1rem;">John Doe</h4>
                    <p style="font-size: 0.8rem; color: var(--text-muted);">Loyal Customer</p>
                </div>
            </div>
        </div>
        <div class="glass reveal" style="padding: 40px; border-radius: 25px; text-align: left;">
            <div style="display: flex; gap: 5px; color: var(--primary); margin-bottom: 20px;">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <p style="color: var(--text-muted); font-style: italic; margin-bottom: 25px;">"My son loves his new superhero tee. The fabric is so soft and the colors are vibrant."</p>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 50px; height: 50px; background: var(--glass-border); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">AS</div>
                <div>
                    <h4 style="font-size: 1rem;">Alice Smith</h4>
                    <p style="font-size: 0.8rem; color: var(--text-muted);">Verified Buyer</p>
                </div>
            </div>
        </div>
        <div class="glass reveal" style="padding: 40px; border-radius: 25px; text-align: left;">
            <div style="display: flex; gap: 5px; color: var(--primary); margin-bottom: 20px;">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
            </div>
            <p style="color: var(--text-muted); font-style: italic; margin-bottom: 25px;">"Fast delivery and great customer support. The navy blazer fits perfectly."</p>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 50px; height: 50px; background: var(--glass-border); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">RK</div>
                <div>
                    <h4 style="font-size: 1rem;">Robert King</h4>
                    <p style="font-size: 0.8rem; color: var(--text-muted);">Premium Member</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
