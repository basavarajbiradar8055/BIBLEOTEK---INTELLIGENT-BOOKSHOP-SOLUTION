<?php
// Create a customer account
require 'config.php';

if (customer_id()) {
    redirect('index.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';

    // check the form
    if ($name == '')                                  $errors[] = 'Please enter your name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))   $errors[] = 'Please enter a valid email.';
    if (!preg_match('/^[0-9]{10}$/', $phone))         $errors[] = 'Phone number must be 10 digits.';
    if (strlen($password) < 6)                        $errors[] = 'Password must be at least 6 characters.';
    if ($password != ($_POST['confirm'] ?? ''))       $errors[] = 'The two passwords do not match.';
    if (query("SELECT id FROM customers WHERE email = ?", [$email])->fetch()) {
        $errors[] = 'An account with this email already exists.';
    }

    if (!$errors) {
        // never save the real password: password_hash turns it into a one-way hash
        query("INSERT INTO customers (name, email, password, phone, address, created_at) VALUES (?, ?, ?, ?, ?, ?)",
              [$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $address, date('Y-m-d H:i:s')]);

        session_regenerate_id(true);
        $_SESSION['customer_id']   = $db->lastInsertId();
        $_SESSION['customer_name'] = $name;
        flash('Your account is ready. Happy reading, ' . $name . '!');
        redirect('index.php');
    }
}

$page_title = 'Create an account';
include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <form class="panel auth-box" method="post">
            <h1>Create an account</h1>
            <?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>
            <label class="field">Full name <input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required></label>
            <label class="field">Email <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
            <label class="field">Phone <input type="tel" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" placeholder="10 digits" required></label>
            <label class="field">Address <textarea name="address" rows="2"><?= e($_POST['address'] ?? '') ?></textarea></label>
            <div class="field-row">
                <label class="field">Password <input type="password" name="password" required></label>
                <label class="field">Confirm password <input type="password" name="confirm" required></label>
            </div>
            <button class="btn btn-block" type="submit">Create account</button>
            <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
