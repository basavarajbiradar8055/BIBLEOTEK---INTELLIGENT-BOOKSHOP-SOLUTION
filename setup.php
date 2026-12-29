<?php
// setup.php - open this page ONCE: http://localhost/bibliotek/setup.php
// It creates the database "bibliotek_shop" and loads database/bibliotek.sql (tables + sample books).

// same settings as config.php
$DB_HOST = 'localhost';
$DB_NAME = 'bibliotek_shop';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $db = new PDO("mysql:host=$DB_HOST;charset=utf8mb4", $DB_USER, $DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $db->exec("CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $db->exec("USE $DB_NAME");

    // if the books table is already there, the shop is set up
    $done = $db->query("SHOW TABLES LIKE 'books'")->fetch();
    if ($done) {
        $message = "The database '$DB_NAME' is already set up. Nothing was changed.";
    } else {
        $db->exec(file_get_contents(__DIR__ . '/database/bibliotek.sql'));
        $message = "Done! The database '$DB_NAME' was created with 8 tables and the sample books.";
    }
} catch (PDOException $e) {
    $message = "Error: " . $e->getMessage() . " (Is MySQL running in XAMPP?)";
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Bibliotek setup</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<section class="section">
    <div class="container">
        <div class="panel auth-box">
            <h1>Bibliotek setup</h1>
            <p><?= htmlspecialchars($message) ?></p>
            <p><a class="btn" href="index.php">Open the shop</a> <a class="btn btn-outline" href="admin/">Open the admin panel</a></p>
            <p class="muted">Demo logins: customer <b>rahul@example.com</b> / <b>rahul123</b>, admin <b>admin</b> / <b>admin123</b></p>
        </div>
    </div>
</section>
</body>
</html>
