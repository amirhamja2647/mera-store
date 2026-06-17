<?php
$pageTitle = 'Cart | MERA';
require_once 'config/database.php';
require_once 'includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $productId = (int) ($_POST['product_id'] ?? 0);

    if ($action === 'add') {
        $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
        $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;
    }

    if ($action === 'remove') {
        unset($_SESSION['cart'][$productId]);
    }

    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;

if ($cart) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($ids);
    $items = $stmt->fetchAll();
}

include 'includes/header.php';
?>
<section class="section-soft py-5">
    <div class="container">
        <h1 class="fw-bold">Shopping Cart</h1>
        <p class="text-muted mb-0">Review your MERA order before checkout.</p>
    </div>
</section>
<section class="container py-5">
    <?php if (!$items): ?>
        <p>Your cart is empty.</p>
        <a class="btn btn-gold" href="shop.php">Continue Shopping</a>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <?php
                    $quantity = $cart[$item['product_id']];
                    $subtotal = $quantity * $item['price'];
                    $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= e($item['product_name']) ?></td>
                        <td><?= money($item['price']) ?></td>
                        <td><?= e($quantity) ?></td>
                        <td><?= money($subtotal) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?= e($item['product_id']) ?>">
                                <button class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="text-end">
            <h2 class="h4">Total: <span class="text-gold"><?= money($total) ?></span></h2>
            <a class="btn btn-gold" href="checkout.php">Place Order</a>
        </div>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
