<!-- Search Overlay -->
<div id="search-overlay" class="search-overlay">
    <div class="close-search" id="close-search">&times;</div>
    <div class="search-container">
        <input type="text" id="search-input" placeholder="Search products...">
    </div>
</div>

<!-- Quick View Modal -->
<div id="quick-view-modal" class="modal">
    <div class="modal-content glass">
        <div class="close-modal">&times;</div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; padding: 40px;">
            <div style="border-radius: 20px; overflow: hidden;">
                <img src="assets/images/placeholder.jpg" id="qv-img" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <div>
                <p id="qv-cat" style="color: var(--primary); font-size: 0.8rem; font-weight: 800; text-transform: uppercase; margin-bottom: 15px;"></p>
                <h2 id="qv-name" style="font-size: 2.5rem; margin-bottom: 15px; border-bottom: 1px solid var(--glass-border); padding-bottom: 15px;"></h2>
                <h3 id="qv-price" class="product-price" style="font-size: 2rem; margin-bottom: 25px;"></h3>
                <p id="qv-desc" style="color: var(--text-muted); line-height: 1.8; margin-bottom: 30px;"></p>
                <a href="#" id="qv-link" class="btn btn-primary" style="width: 100%; text-align: center;">View Full Details</a>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="footer-content reveal">
        <div class="footer-section">
            <h3 class="logo" style="margin-bottom: 20px;">BoysZone</h3>
            <p>Style for Men. Comfort for Kids. Your premium fashion destination.</p>
        </div>
        <div class="footer-section">
            <h4>Quick Links</h4>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Shop All</a></li>
                <li><a href="cart.php">Cart</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Support</h4>
            <ul>
                <li><a href="shipping.php">Shipping Policy</a></li>
                <li><a href="privacy.php">Privacy Policy</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> BoysZone Men's & Kids' Wear. All rights reserved.</p>
    </div>
</footer>

<!-- JS Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
