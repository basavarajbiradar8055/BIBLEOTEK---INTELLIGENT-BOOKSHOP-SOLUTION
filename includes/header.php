<?php
// Top of every customer page: <head>, the menu bar and the flash message.
// Each page sets $page_title before including this file.

// categories for the menu
$menu_categories = query("SELECT * FROM categories ORDER BY id")->fetchAll();

// number of books in the cart (for the cart badge)
$cart_count = 0;
if (customer_id()) {
    $cart_count = query("SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE customer_id = ?", [customer_id()])->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title ?? 'Bibliotek') ?> - Bibliotek</title>
    <link rel="icon" href="assets/img/logo.jpg">
    <link rel="stylesheet" href="assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="index.php"><img src="assets/img/logo.jpg" alt=""> Bibliotek</a>

        <button class="menu-button" id="menu-button" aria-label="Open menu"><i class="fa fa-bars"></i></button>

        <nav class="menu" id="menu">
            <a href="index.php">Home</a>
            <a href="books.php">Books</a>
            <div class="dropdown">
                <a href="books.php">Categories <i class="fa fa-caret-down"></i></a>
                <div class="dropdown-list">
                    <?php foreach ($menu_categories as $cat): ?>
                        <a href="books.php?category=<?= $cat['id'] ?>"><?= e($cat['name']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="about.php">About</a>

            <form class="search" action="books.php" method="get">
                <input type="search" name="q" placeholder="Search books" value="<?= e($_GET['q'] ?? '') ?>">
                <button type="submit" aria-label="Search"><i class="fa fa-search"></i></button>
            </form>

            <?php if (customer_id()): ?>
                <a class="cart-link" href="cart.php"><i class="fa fa-shopping-cart"></i> <span class="badge"><?= $cart_count ?></span></a>
                <a href="orders.php">My orders</a>
                <a href="logout.php" title="Log out"><i class="fa fa-sign-out-alt"></i></a>
            <?php else: ?>
                <a class="btn btn-outline" href="login.php"><i class="fa fa-user"></i> Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main>
<div class="container"><?php show_flash(); ?></div>
