<?php
$pageTitle = 'Login | MERA';
require_once 'config/database.php';
require_once 'includes/helpers.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header('Location: account.php');
        exit;
    }

    $error = 'Invalid email or password.';
}

include 'includes/header.php';
?>
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h1 class="fw-bold">Login</h1>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="post" class="border rounded p-4">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input class="form-control" type="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input class="form-control" type="password" name="password" required>
                </div>
                <button class="btn btn-gold w-100">Login</button>
                <p class="mt-3 mb-0">No account? <a href="register.php">Register here</a>.</p>
            </form>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
