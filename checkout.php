<?php
$pageTitle = 'Checkout | MERA';
require_once 'config/database.php';
require_once 'includes/helpers.php';

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: cart.php');
    exit;
}

$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll();
$total = 0;

foreach ($products as $product) {
    $total += $product['price'] * $cart[$product['product_id']];
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = trim($_POST['customer_name'] ?? ($_SESSION['user']['name'] ?? ''));
    $customerEmail = trim($_POST['customer_email'] ?? ($_SESSION['user']['email'] ?? ''));
    $customerPhone = trim($_POST['customer_phone'] ?? ($_SESSION['user']['phone_number'] ?? ''));
    $deliveryAddress = trim($_POST['delivery_address'] ?? '');

    if ($customerName === '' || $customerPhone === '' || $deliveryAddress === '') {
        $error = 'Please enter your name, phone number, and delivery address.';
    } else {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('
        INSERT INTO orders
            (user_id, customer_name, customer_email, customer_phone, delivery_address, payment_method, total_amount, order_status)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $stmt->execute([
        $_SESSION['user']['user_id'] ?? null,
        $customerName,
        $customerEmail,
        $customerPhone,
        $deliveryAddress,
        'Cash on Delivery',
        $total,
        'Pending'
    ]);
    $orderId = $pdo->lastInsertId();

    $detail = $pdo->prepare('INSERT INTO order_details (order_id, product_id, quantity) VALUES (?, ?, ?)');
    foreach ($products as $product) {
        $detail->execute([$orderId, $product['product_id'], $cart[$product['product_id']]]);
    }

    $pdo->commit();
    $_SESSION['cart'] = [];
    header('Location: order_success.php?order=' . $orderId);
    exit;
    }
}

include 'includes/header.php';
?>
<section class="container py-5">
    <h1 class="fw-bold">Place Order</h1>
    <p class="text-muted">No account is required. All MERA orders use cash on delivery.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <form method="post" class="border rounded p-4">
                <h2 class="h5 mb-3">Delivery Details</h2>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input class="form-control" name="customer_name" value="<?= e($_POST['customer_name'] ?? ($_SESSION['user']['name'] ?? '')) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input class="form-control" name="customer_phone" value="<?= e($_POST['customer_phone'] ?? ($_SESSION['user']['phone_number'] ?? '')) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input class="form-control" type="email" name="customer_email" value="<?= e($_POST['customer_email'] ?? ($_SESSION['user']['email'] ?? '')) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Delivery Address</label>
                    <textarea class="form-control" name="delivery_address" rows="4" required><?= e($_POST['delivery_address'] ?? '') ?></textarea>
                </div>
                <div class="alert alert-warning mb-3">
                    Payment method: <strong>Cash on Delivery</strong>
                </div>
                <button class="btn btn-gold btn-lg">Confirm Cash on Delivery Order</button>
            </form>
        </div>
        <div class="col-lg-5">
            <div class="border rounded p-4">
                <h2 class="h5">Order Summary</h2>
                <?php foreach ($products as $product): ?>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span><?= e($product['product_name']) ?> x <?= e($cart[$product['product_id']]) ?></span>
                        <strong><?= money($product['price'] * $cart[$product['product_id']]) ?></strong>
                    </div>
                <?php endforeach; ?>
                <div class="d-flex justify-content-between pt-3">
                    <strong>Total</strong>
                    <strong class="text-gold"><?= money($total) ?></strong>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
