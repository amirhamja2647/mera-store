<?php
$pageTitle = 'My Account | MERA';
require_once 'config/database.php';
require_once 'includes/helpers.php';
require_login();

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY order_id DESC');
$stmt->execute([$_SESSION['user']['user_id']]);
$orders = $stmt->fetchAll();
include 'includes/header.php';
?>
<section class="container py-5">
    <h1 class="fw-bold">My Account</h1>
    <?php if (isset($_GET['ordered'])): ?><div class="alert alert-success">Your order has been placed successfully.</div><?php endif; ?>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="border rounded p-4">
                <h2 class="h5">Profile</h2>
                <p class="mb-1"><strong>Name:</strong> <?= e($_SESSION['user']['name']) ?></p>
                <p class="mb-1"><strong>Email:</strong> <?= e($_SESSION['user']['email']) ?></p>
                <p class="mb-0"><strong>Phone:</strong> <?= e($_SESSION['user']['phone_number']) ?></p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="border rounded p-4">
                <h2 class="h5">Orders</h2>
                <?php if (!$orders): ?>
                    <p class="text-muted mb-0">No orders yet.</p>
                <?php else: ?>
                    <table class="table">
                        <tr><th>Order ID</th><th>Date</th><th>Total</th><th>Status</th></tr>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?= e($order['order_id']) ?></td>
                                <td><?= e($order['order_date']) ?></td>
                                <td><?= money($order['total_amount']) ?></td>
                                <td><?= e($order['order_status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
