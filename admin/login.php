<?php
// Admin login (a separate table and a separate session key from customers)
require '../config.php';

if (!empty($_SESSION['admin_id'])) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $admin = query("SELECT * FROM admins WHERE username = ?", [trim($_POST['username'] ?? '')])->fetch();

    if ($admin && password_verify($_POST['password'] ?? '', $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        redirect('index.php');
    }
    $error = 'Wrong username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin login - Bibliotek</title>
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="section-cream">
<section class="section">
    <div class="container">
        <form class="panel auth-box" method="post">
            <p class="eyebrow">Bibliotek</p>
            <h1>Admin login</h1>
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <label class="field">Username <input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" required></label>
            <label class="field">Password <input type="password" name="password" required></label>
            <button class="btn btn-block" type="submit">Log in</button>
            <p class="auth-switch"><a href="../index.php"><i class="fa fa-arrow-left"></i> Back to the shop</a></p>
        </form>
    </div>
</section>
</body>
</html>
