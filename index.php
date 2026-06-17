<?php
$pageTitle = 'MERA | Perfumes and Slider Shoes';
require_once 'config/database.php';
$products = $pdo->query('SELECT * FROM products ORDER BY product_id DESC LIMIT 4')->fetchAll();
include 'includes/header.php';
?>
<section class="hero">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <p class="eyebrow mb-3">White and gold online store</p>
                <h1 class="hero-title">MERA</h1>
                <p class="hero-copy">Affordable perfumes and slider shoes chosen for students, young adults, and fashion conscious shoppers.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="shop.php" class="btn btn-gold btn-lg">Shop Now</a>
                    <a href="about.php" class="btn btn-outline-gold btn-lg">About MERA</a>
                </div>
                <div class="hero-stats">
                    <div><strong>COD</strong><span>Cash on delivery</span></div>
                    <div><strong>2</strong><span>Product categories</span></div>
                    <div><strong>24/7</strong><span>Online shopping</span></div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-visual">
                    <img src="assets/img/logo.jpg" alt="MERA gold logo" class="hero-logo">
                    <div class="hero-product-card hero-product-card-one">
                        <span>Perfumes</span>
                        <strong>Fresh daily scents</strong>
                    </div>
                    <div class="hero-product-card hero-product-card-two">
                        <span>Slides</span>
                        <strong>Comfort style</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="trust-section">
    <div class="container">
        <div class="trust-grid">
            <div><strong>Easy Ordering</strong><span>No login needed at checkout</span></div>
            <div><strong>Cash on Delivery</strong><span>Pay when your order arrives</span></div>
            <div><strong>Admin Managed</strong><span>Orders and products stay organized</span></div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="section-heading">
        <p class="eyebrow">Shop by category</p>
        <h2>Two simple ways to complete the look</h2>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <a class="category-tile perfume-tile" href="shop.php?category=Perfumes">
                <span>Perfumes</span>
                <strong>Signature scents for everyday confidence</strong>
            </a>
        </div>
        <div class="col-md-6">
            <a class="category-tile slides-tile" href="shop.php?category=Slider+Shoes">
                <span>Slider Shoes</span>
                <strong>Clean comfort for campus and casual days</strong>
            </a>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="section-heading d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        <div>
            <p class="eyebrow">Featured products</p>
            <h2>Popular picks from MERA</h2>
        </div>
        <a href="shop.php" class="btn btn-outline-gold">View Shop</a>
    </div>
    <div class="row g-4">
        <?php foreach ($products as $product): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="product-card">
                    <img src="<?= e($product['image']) ?>" alt="<?= e($product['product_name']) ?>">
                    <div class="p-3">
                        <span class="badge badge-gold mb-2"><?= e($product['category']) ?></span>
                        <h3 class="h5"><?= e($product['product_name']) ?></h3>
                        <p class="text-muted small"><?= e(substr($product['description'], 0, 70)) ?>...</p>
                        <div class="d-flex align-items-center justify-content-between gap-3 mb-3">
                            <p class="fw-bold text-gold mb-0"><?= money($product['price']) ?></p>
                            <span class="small text-muted">COD</span>
                        </div>
                        <a class="btn btn-gold w-100" href="product.php?id=<?= e($product['product_id']) ?>">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section-soft py-5">
    <div class="container">
        <div class="cta-band">
            <div>
                <p class="eyebrow">Ready to order</p>
                <h2>Choose your product and pay on delivery</h2>
                <p class="text-muted mb-0">A simple MERA checkout built for quick local online orders.</p>
            </div>
            <a href="shop.php" class="btn btn-gold btn-lg">Start Shopping</a>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
