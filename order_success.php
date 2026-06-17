<?php
$pageTitle = 'Order Placed | MERA';
require_once 'config/database.php';
require_once 'includes/helpers.php';

$orderId = (int) ($_GET['order'] ?? 0);
include 'includes/header.php';
?>
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 text-center">
            <div class="border rounded p-5">
                <h1 class="fw-bold">Order Placed</h1>
                <p class="lead text-muted">Thank you for shopping with MERA.</p>
                <?php if ($orderId): ?>
                    <p>Your order number is <strong>#<?= e($orderId) ?></strong>.</p>
                <?php endif; ?>
                <p>Payment method: <strong class="text-gold">Cash on Delivery</strong></p>
                <a class="btn btn-gold" href="shop.php">Continue Shopping</a>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
