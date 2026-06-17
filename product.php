<?php
$pageTitle = 'Product Details | MERA';
require_once 'config/database.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM products WHERE product_id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    http_response_code(404);
    die('Product not found.');
}

include 'includes/header.php';
?>
<section class="container py-5">
    <div class="row g-5 align-items-start">
        <div class="col-lg-6">
            <img src="<?= e($product['image']) ?>" alt="<?= e($product['product_name']) ?>" class="product-detail-img rounded">
        </div>
        <div class="col-lg-6">
            <span class="badge badge-gold mb-3"><?= e($product['category']) ?></span>
            <h1 class="fw-bold"><?= e($product['product_name']) ?></h1>
            <p class="display-6 text-gold fw-bold"><?= money($product['price']) ?></p>
            <p class="text-muted"><?= e($product['description']) ?></p>
            <form action="cart.php" method="post" class="row g-3">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= e($product['product_id']) ?>">
                <div class="col-4">
                    <input class="form-control" type="number" name="quantity" value="1" min="1">
                </div>
                <div class="col-8">
                    <button class="btn btn-gold w-100">Add to Cart</button>
                </div>
            </form>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
