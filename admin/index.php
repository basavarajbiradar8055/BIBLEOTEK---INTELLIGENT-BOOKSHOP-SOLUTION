<?php
// Admin dashboard: numbers at a glance, latest orders and books that are running out
require '../config.php';
require_admin();

$books     = query("SELECT COUNT(*) FROM books WHERE active = 1")->fetchColumn();
$copies    = query("SELECT COALESCE(SUM(stock), 0) FROM books WHERE active = 1")->fetchColumn();
$low       = query("SELECT COUNT(*) FROM books WHERE active = 1 AND stock <= 5")->fetchColumn();
$customers = query("SELECT COUNT(*) FROM customers")->fetchColumn();
$pending   = query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'")->fetchColumn();
$sales     = query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status != 'Cancelled'")->fetchColumn();

$latest = query("SELECT o.*, c.name FROM orders o JOIN customers c ON c.id = o.customer_id
                 ORDER BY o.created_at DESC LIMIT 6")->fetchAll();
$running_out = query("SELECT * FROM books WHERE active = 1 AND stock <= 5 ORDER BY stock, title LIMIT 6")->fetchAll();

$page_title = 'Dashboard';
$active = 'index.php';
include 'includes/header.php';
?>

<div class="admin-top">
    <h1>Welcome, <?= e($_SESSION['admin_name']) ?></h1>
    <a class="btn" href="book_form.php"><i class="fa fa-plus"></i> Add a book</a>
</div>

<!-- each box opens the page with more detail -->
<div class="cards">
    <a class="card" href="books.php"><i class="fa fa-book"></i><div><strong><?= $books ?></strong><span>Books for sale</span></div></a>
    <a class="card" href="books.php"><i class="fa fa-layer-group"></i><div><strong><?= $copies ?></strong><span>Copies in stock</span></div></a>
    <a class="card" href="books.php?filter=low"><i class="fa fa-exclamation-triangle"></i><div><strong><?= $low ?></strong><span>Low stock (5 or less)</span></div></a>
    <a class="card" href="customers.php"><i class="fa fa-users"></i><div><strong><?= $customers ?></strong><span>Customers</span></div></a>
    <a class="card" href="orders.php?status=Pending"><i class="fa fa-clock"></i><div><strong><?= $pending ?></strong><span>Pending orders</span></div></a>
    <a class="card" href="sales.php"><i class="fa fa-rupee-sign"></i><div><strong><?= rupees($sales) ?></strong><span>Total sales</span></div></a>
</div>

<div class="two-cols">
    <div class="panel">
        <h2>Latest orders</h2>
        <div class="table-wrap">
            <table>
                <tr><th>Order</th><th>Customer</th><th>Date</th><th class="num">Total</th><th>Status</th></tr>
                <?php foreach ($latest as $o): ?>
                    <tr>
                        <td><a href="order.php?id=<?= $o['id'] ?>">#<?= $o['id'] ?></a></td>
                        <td><?= e($o['name']) ?></td>
                        <td><?= date('d M', strtotime($o['created_at'])) ?></td>
                        <td class="num"><?= rupees($o['total']) ?></td>
                        <td><span class="status status-<?= strtolower($o['status']) ?>"><?= $o['status'] ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <div class="panel">
        <h2>Running out</h2>
        <?php if (!$running_out): ?><p class="muted">Every book has more than 5 copies.</p><?php endif; ?>
        <table>
            <?php foreach ($running_out as $b): ?>
                <tr>
                    <td><a href="book_form.php?id=<?= $b['id'] ?>"><?= e($b['title']) ?></a></td>
                    <td class="num low"><?= $b['stock'] ?> left</td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
