<?php
// Layout of every admin page: the sidebar menu on the left and the page on the right.
// Each page sets $page_title and $active (the menu link to highlight) before including this file.
$links = [
    'index.php'          => ['fa-tachometer-alt', 'Dashboard'],
    'books.php'          => ['fa-book', 'Books'],
    'categories.php'     => ['fa-th-large', 'Categories'],
    'sub_categories.php' => ['fa-list', 'Sub categories'],
    'orders.php'         => ['fa-shopping-bag', 'Orders'],
    'customers.php'      => ['fa-users', 'Customers'],
    'sales.php'          => ['fa-chart-line', 'Sales report'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> - Bibliotek Admin</title>
    <link rel="icon" href="../assets/img/logo.jpg">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin">
    <aside class="sidebar">
        <a class="brand" href="index.php"><img src="../assets/img/logo.jpg" alt=""> Bibliotek</a>
        <nav>
            <?php foreach ($links as $file => $link): ?>
                <a href="<?= $file ?>" class="<?= $active == $file ? 'active' : '' ?>"><i class="fa <?= $link[0] ?>"></i> <?= $link[1] ?></a>
            <?php endforeach; ?>
            <a href="../index.php" target="_blank"><i class="fa fa-store"></i> View shop</a>
            <a href="logout.php"><i class="fa fa-sign-out-alt"></i> Log out</a>
        </nav>
    </aside>

    <main class="admin-main">
        <?php show_flash(); ?>
