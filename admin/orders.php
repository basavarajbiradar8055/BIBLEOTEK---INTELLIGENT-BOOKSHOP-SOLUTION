<?php
// Orders: every order, filtered by status, with a search by order number or customer name
require '../config.php';
require_admin();

$statuses = array_merge($ORDER_STEPS, ['Cancelled']);
$status = in_array($_GET['status'] ?? '', $statuses) ? $_GET['status'] : '';
$search = trim($_GET['q'] ?? '');

$where  = "1 = 1";
$params = [];
if ($status != '') {
    $where .= " AND o.status = ?";
    $params[] = $status;
}
if ($search != '') {
    $where .= " AND (o.id = ? OR c.name LIKE ?)";
    $params[] = (int) ltrim($search, '#');
    $params[] = "%$search%";
}

$orders = query("SELECT o.*, c.name, c.phone,
                        (SELECT SUM(quantity) FROM order_items WHERE order_id = o.id) AS books
                 FROM orders o
                 JOIN customers c ON c.id = o.customer_id
                 WHERE $where
                 ORDER BY o.created_at DESC", $params)->fetchAll();

// how many orders have each status (for the buttons at the top)
$counts = [];
foreach (query("SELECT status, COUNT(*) AS n FROM orders GROUP BY status")->fetchAll() as $row) {
    $counts[$row['status']] = $row['n'];
}

$page_title = 'Orders';
$active = 'orders.php';
include 'includes/header.php';
?>

<div class="admin-top"><h1>Orders</h1></div>

<div class="chips">
    <a href="orders.php" class="<?= $status == '' ? 'active' : '' ?>">All (<?= array_sum($counts) ?>)</a>
    <?php foreach ($statuses as $s): ?>
        <a href="orders.php?status=<?= $s ?>" class="<?= $status == $s ? 'active' : '' ?>"><?= $s ?> (<?= $counts[$s] ?? 0 ?>)</a>
    <?php endforeach; ?>
</div>

<form class="filters" method="get">
    <input type="hidden" name="status" value="<?= e($status) ?>">
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Order number or customer">
    <button class="btn btn-small" type="submit"><i class="fa fa-search"></i> Search</button>
</form>

<div class="panel table-wrap">
    <table>
        <tr><th>Order</th><th>Date</th><th>Customer</th><th class="num">Books</th><th class="num">Total</th><th>Paid</th><th>Status</th><th></th></tr>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><strong>#<?= $o['id'] ?></strong></td>
                <td><?= date('d M Y, h:i A', strtotime($o['created_at'])) ?></td>
                <td><?= e($o['name']) ?><br><span class="muted"><?= e($o['phone']) ?></span></td>
                <td class="num"><?= $o['books'] ?></td>
                <td class="num"><?= rupees($o['total']) ?></td>
                <td><?= $o['paid'] ? 'Yes' : 'No' ?></td>
                <td><span class="status status-<?= strtolower($o['status']) ?>"><?= $o['status'] ?></span></td>
                <td><a class="btn btn-outline btn-small" href="order.php?id=<?= $o['id'] ?>">Open</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$orders): ?><tr><td colspan="8" class="muted">No orders found.</td></tr><?php endif; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
