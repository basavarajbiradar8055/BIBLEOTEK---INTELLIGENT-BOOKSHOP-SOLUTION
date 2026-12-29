<?php
// Customers: everyone who has an account, with how many orders they placed and how much they spent
require '../config.php';
require_admin();

// LEFT JOIN keeps customers who have no orders yet (their count is 0)
$customers = query("SELECT c.*, COUNT(o.id) AS orders, COALESCE(SUM(o.total), 0) AS spent
                    FROM customers c
                    LEFT JOIN orders o ON o.customer_id = c.id AND o.status != 'Cancelled'
                    GROUP BY c.id
                    ORDER BY spent DESC")->fetchAll();

$page_title = 'Customers';
$active = 'customers.php';
include 'includes/header.php';
?>

<div class="admin-top"><h1>Customers</h1></div>

<div class="panel table-wrap">
    <table>
        <tr><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th class="num">Orders</th><th class="num">Spent</th></tr>
        <?php foreach ($customers as $c): ?>
            <tr>
                <td><strong><?= e($c['name']) ?></strong></td>
                <td><?= e($c['email']) ?></td>
                <td><?= e($c['phone']) ?></td>
                <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                <td class="num"><a href="orders.php?q=<?= urlencode($c['name']) ?>"><?= $c['orders'] ?></a></td>
                <td class="num"><?= rupees($c['spent']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
