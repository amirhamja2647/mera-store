<?php
$pageTitle = 'Shop | MERA';
require_once 'config/database.php';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$sql = 'SELECT * FROM products WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND product_name LIKE ?';
    $params[] = '%' . $search . '%';
}

if ($category !== '') {
    $sql .= ' AND category = ?';
    $params[] = $category;
}

$sql .= ' ORDER BY product_id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
include 'includes/header.php';
?>
<section class="page-hero py-5">
    <div class="container">
        <p class="eyebrow">MERA catalog</p>
        <h1 class="fw-bold">Shop perfumes and slider shoes</h1>
        <p class="text-muted mb-0">Find your favorite product, place the order, and pay with cash on delivery.</p>
    </div>
</section>
<section class="container py-5">
    <form class="row g-3 mb-5 shop-filter">
        <div class="col-md-6">
            <input class="form-control" name="search" value="<?= e($search) ?>" placeholder="Search products">
        </div>
        <div class="col-md-4">
            <select class="form-select" name="category">
                <option value="">All Categories</option>
                <option value="Perfumes" <?= $category === 'Perfumes' ? 'selected' : '' ?>>Perfumes</option>
                <option value="Slider Shoes" <?= $category === 'Slider Shoes' ? 'selected' : '' ?>>Slider Shoes</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-gold w-100">Search</button>
        </div>
    </form>
    <div class="section-heading">
        <p class="eyebrow">Products</p>
        <h2><?= count($products) ?> items available</h2>
    </div>
    <div class="row g-4">
        <?php foreach ($products as $product): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="product-card">
                    <img src="<?= e($product['image']) ?>" alt="<?= e($product['product_name']) ?>">
                    <div class="p-3">
                        <span class="badge badge-gold mb-2"><?= e($product['category']) ?></span>
                        <h2 class="h5"><?= e($product['product_name']) ?></h2>
                        <p class="text-muted small"><?= e(substr($product['description'], 0, 80)) ?>...</p>
                        <p class="fw-bold text-gold"><?= money($product['price']) ?></p>
                        <a class="btn btn-gold w-100" href="product.php?id=<?= e($product['product_id']) ?>">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
