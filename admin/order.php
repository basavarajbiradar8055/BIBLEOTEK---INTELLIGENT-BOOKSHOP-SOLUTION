<?php
// One order: the customer, the books, and a form to move the order to its next status
require '../config.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$order = query("SELECT o.*, c.name, c.email, c.phone FROM orders o JOIN customers c ON c.id = o.customer_id WHERE o.id = ?", [$id])->fetch();
if (!$order) {
    flash('Order not found.', 'error');
    redirect('orders.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new = $_POST['status'] ?? '';

    if ($order['status'] == 'Cancelled') {
        flash('A cancelled order cannot be changed.', 'error');
    } elseif ($new == 'Cancelled') {
        cancel_order($id);   // also puts the books back in stock
        flash("Order #$id was cancelled and its books went back into stock.");
    } elseif (in_array($new, $ORDER_STEPS)) {
        // Cash on Delivery: the money is collected when the books are delivered
        $paid = ($new == 'Delivered') ? 1 : $order['paid'];
        query("UPDATE orders SET status = ?, paid = ? WHERE id = ?", [$new, $paid, $id]);
        flash("Order #$id is now $new.");
    }
    redirect("order.php?id=$id");
}

$items = query("SELECT oi.*, b.title, b.author, b.cover FROM order_items oi JOIN books b ON b.id = oi.book_id WHERE oi.order_id = ?", [$id])->fetchAll();

$page_title = "Order #$id";
$active = 'orders.php';
include 'includes/header.php';
?>

<div class="admin-top">
    <h1>Order #<?= $id ?> <span class="status status-<?= strtolower($order['status']) ?>"><?= $order['status'] ?></span></h1>
    <a class="btn btn-outline" href="orders.php"><i class="fa fa-arrow-left"></i> All orders</a>
</div>

<div class="two-cols">
    <div class="panel table-wrap">
        <h2>Books</h2>
        <table>
            <tr><th></th><th>Book</th><th class="num">Qty</th><th class="num">Price</th><th class="num">Amount</th></tr>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><img class="thumb" src="<?= cover_url($item['cover'], '../') ?>" alt=""></td>
                    <td><strong><?= e($item['title']) ?></strong><br><span class="muted"><?= e($item['author']) ?></span></td>
                    <td class="num"><?= $item['quantity'] ?></td>
                    <td class="num"><?= rupees($item['price']) ?></td>
                    <td class="num"><?= rupees($item['price'] * $item['quantity']) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr><td colspan="4" class="num"><strong>Total</strong></td><td class="num"><strong><?= rupees($order['total']) ?></strong></td></tr>
        </table>
    </div>

    <div>
        <div class="panel">
            <h2>Customer</h2>
            <p><strong><?= e($order['name']) ?></strong><br><?= e($order['phone']) ?><br><?= e($order['email']) ?></p>
            <p><span class="muted">Deliver to</span><br><?= nl2br(e($order['address'])) ?></p>
            <p><span class="muted">Ordered on</span><br><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></p>
            <p><span class="muted">Payment</span><br>Cash on Delivery &middot; <?= $order['paid'] ? 'Paid' : 'Not paid yet' ?></p>
        </div>

        <?php if ($order['status'] != 'Cancelled'): ?>
            <form class="panel" method="post" style="margin-top:20px">
                <h2>Update status</h2>
                <div class="inline-form">
                    <select name="status">
                        <?php foreach (array_merge($ORDER_STEPS, ['Cancelled']) as $s): ?>
                            <option <?= $s == $order['status'] ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn" type="submit">Save</button>
                </div>
                <p class="muted">Delivered also marks the order as paid. Cancelled puts the books back in stock.</p>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
