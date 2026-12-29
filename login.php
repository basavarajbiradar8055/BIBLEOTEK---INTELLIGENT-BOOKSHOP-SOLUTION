<?php
// Customer login
require 'config.php';

if (customer_id()) {
    redirect('index.php');   // already logged in
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $customer = query("SELECT * FROM customers WHERE email = ?", [$email])->fetch();

    // password_verify compares the typed password with the hash saved by password_hash
    if ($customer && password_verify($password, $customer['password'])) {
        session_regenerate_id(true);   // new session id after login (stops session fixation)
        $_SESSION['customer_id']   = $customer['id'];
        $_SESSION['customer_name'] = $customer['name'];
        flash('Welcome back, ' . $customer['name'] . '!');
        redirect('index.php');
    }
    $error = 'Wrong email or password.';
}

$page_title = 'Login';
include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <form class="panel auth-box" method="post">
            <h1>Log in</h1>
            <p class="muted">Log in to buy books and see your orders.</p>
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <label class="field">Email <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
            <label class="field">Password <input type="password" name="password" required></label>
            <button class="btn btn-block" type="submit">Log in</button>
            <p class="auth-switch">New here? <a href="register.php">Create an account</a></p>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
