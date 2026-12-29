<?php
// My orders: every order of the logged-in customer, its books and its status
require 'config.php';
require_customer();
$me = customer_id();

// cancel an order (only while it is still Pending)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order = query("SELECT * FROM orders WHERE id = ? AND customer_id = ?", [$_POST['order_id'], $me])->fetch();
    if ($order && $order['status'] == 'Pending') {
        cancel_order($order['id']);
        flash('Order #' . $order['id'] . ' was cancelled.');
    } else {
        flash('This order can no longer be cancelled.', 'error');
    }
    redirect('orders.php');
}

$orders = query("SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC", [$me])->fetchAll();

$page_title = 'My orders';
include 'includes/header.php';
?>

<div class="page-head"><div class="container"><h1>My orders</h1></div></div>

<section class="section">
    <div class="container narrow">
        <?php if (!$orders): ?>
            <div class="empty"><i class="fa fa-box-open"></i><p>You have not ordered anything yet.</p><a class="btn" href="books.php">Browse books</a></div>
        <?php endif; ?>

        <?php foreach ($orders as $order):
            $items = query("SELECT oi.*, b.title, b.cover FROM order_items oi JOIN books b ON b.id = oi.book_id WHERE oi.order_id = ?", [$order['id']])->fetchAll();
            $step = array_search($order['status'], $ORDER_STEPS);   // 0 to 3, or false when cancelled
        ?>
            <div class="panel order">
                <div class="order-head">
                    <div><strong>Order #<?= $order['id'] ?></strong> <span class="muted">&middot; <?= date('d M Y', strtotime($order['created_at'])) ?></span></div>
                    <span class="status status-<?= strtolower($order['status']) ?>"><?= $order['status'] ?></span>
                </div>

                <?php if ($step !== false): ?>
                    <ol class="steps">
                        <?php foreach ($ORDER_STEPS as $i => $name): ?>
                            <li class="<?= $i <= $step ? 'done' : '' ?>"><?= $name ?></li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>

                <?php foreach ($items as $item): ?>
                    <div class="order-item">
                        <img src="<?= cover_url($item['cover']) ?>" alt="">
                        <a href="book.php?id=<?= $item['book_id'] ?>"><?= e($item['title']) ?></a>
                        <span class="muted"><?= $item['quantity'] ?> &times; <?= rupees($item['price']) ?></span>
                    </div>
                <?php endforeach; ?>

                <div class="order-foot">
                    <span>Total <strong><?= rupees($order['total']) ?></strong> &middot; Cash on Delivery<?= $order['paid'] ? ' (paid)' : '' ?></span>
                    <?php if ($order['status'] == 'Pending'): ?>
                        <form method="post" onsubmit="return confirm('Cancel this order?')">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <button class="btn btn-outline btn-small" type="submit">Cancel order</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
