<?php
$pageTitle = 'Register | MERA';
require_once 'config/database.php';
require_once 'includes/helpers.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, phone_number, role) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, 'customer']);
        header('Location: login.php');
        exit;
    } catch (PDOException $e) {
        $error = 'This email is already registered.';
    }
}

include 'includes/header.php';
?>
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h1 class="fw-bold">Create Account</h1>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="post" class="border rounded p-4">
                <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
                <div class="mb-3"><label class="form-label">Phone Number</label><input class="form-control" name="phone"></div>
                <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
                <button class="btn btn-gold w-100">Register</button>
            </form>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
