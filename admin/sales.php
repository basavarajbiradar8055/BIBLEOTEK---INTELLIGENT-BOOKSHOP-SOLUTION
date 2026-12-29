<?php
// Sales report between two dates: totals, the orders, and the best-selling books.
// It can be printed, or downloaded as a CSV file that opens in Excel.
require '../config.php';
require_admin();

// dates from the form; by default from the start of last month until today
$from = $_GET['from'] ?? date('Y-m-01', strtotime('-1 month'));
$to   = $_GET['to'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) $from = date('Y-m-01');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $to))   $to = date('Y-m-d');

// orders in the date range (cancelled orders are not sales)
$orders = query("SELECT o.id, o.created_at, o.total, o.status, c.name,
                        (SELECT SUM(quantity) FROM order_items WHERE order_id = o.id) AS books
                 FROM orders o
                 JOIN customers c ON c.id = o.customer_id
                 WHERE o.status != 'Cancelled' AND DATE(o.created_at) BETWEEN ? AND ?
                 ORDER BY o.created_at", [$from, $to])->fetchAll();

// download as CSV: send the rows instead of a web page
if (isset($_GET['export'])) {
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=\"sales_{$from}_to_{$to}.csv\"");
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Order', 'Date', 'Customer', 'Books', 'Total', 'Status']);
    foreach ($orders as $o) {
        fputcsv($out, [$o['id'], $o['created_at'], $o['name'], $o['books'], $o['total'], $o['status']]);
    }
    exit;
}

$revenue = array_sum(array_column($orders, 'total'));
$copies  = array_sum(array_column($orders, 'books'));

$top_books = query("SELECT b.title, SUM(oi.quantity) AS copies, SUM(oi.quantity * oi.price) AS amount
                    FROM order_items oi
                    JOIN orders o ON o.id = oi.order_id
                    JOIN books b ON b.id = oi.book_id
                    WHERE o.status != 'Cancelled' AND DATE(o.created_at) BETWEEN ? AND ?
                    GROUP BY b.id, b.title
                    ORDER BY copies DESC, amount DESC
                    LIMIT 5", [$from, $to])->fetchAll();

$page_title = 'Sales report';
$active = 'sales.php';
include 'includes/header.php';
?>

<div class="admin-top">
    <h1>Sales report</h1>
    <div class="row-actions no-print">
        <button class="btn btn-outline" onclick="window.print()"><i class="fa fa-print"></i> Print</button>
        <a class="btn" href="sales.php?from=<?= $from ?>&to=<?= $to ?>&export=1"><i class="fa fa-file-csv"></i> Download CSV</a>
    </div>
</div>

<form class="filters no-print" method="get">
    <label>From <input type="date" name="from" value="<?= $from ?>"></label>
    <label>To <input type="date" name="to" value="<?= $to ?>"></label>
    <button class="btn btn-small" type="submit">Show</button>
</form>

<p class="muted"><?= date('d M Y', strtotime($from)) ?> to <?= date('d M Y', strtotime($to)) ?></p>

<div class="cards">
    <div class="card"><i class="fa fa-rupee-sign"></i><div><strong><?= rupees($revenue) ?></strong><span>Sales</span></div></div>
    <div class="card"><i class="fa fa-receipt"></i><div><strong><?= count($orders) ?></strong><span>Orders</span></div></div>
    <div class="card"><i class="fa fa-book"></i><div><strong><?= $copies ?></strong><span>Copies sold</span></div></div>
</div>

<div class="two-cols">
    <div class="panel table-wrap">
        <h2>Orders</h2>
        <table>
            <tr><th>Date</th><th>Order</th><th>Customer</th><th class="num">Books</th><th class="num">Total</th><th>Status</th></tr>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                    <td>#<?= $o['id'] ?></td>
                    <td><?= e($o['name']) ?></td>
                    <td class="num"><?= $o['books'] ?></td>
                    <td class="num"><?= rupees($o['total']) ?></td>
                    <td><?= $o['status'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$orders): ?><tr><td colspan="6" class="muted">No sales in these dates.</td></tr><?php endif; ?>
        </table>
    </div>

    <div class="panel table-wrap">
        <h2>Best-selling books</h2>
        <table>
            <tr><th>Book</th><th class="num">Copies</th><th class="num">Amount</th></tr>
            <?php foreach ($top_books as $b): ?>
                <tr><td><?= e($b['title']) ?></td><td class="num"><?= $b['copies'] ?></td><td class="num"><?= rupees($b['amount']) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
