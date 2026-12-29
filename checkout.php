<?php
// Checkout: confirm the address and place the order (Cash on Delivery)
require 'config.php';
require_customer();
$me = customer_id();

$customer = query("SELECT * FROM customers WHERE id = ?", [$me])->fetch();
$items = query("SELECT cart.quantity, b.id, b.title, b.price, b.stock
                FROM cart JOIN books b ON b.id = cart.book_id
                WHERE cart.customer_id = ? AND b.active = 1", [$me])->fetchAll();

if (!$items) {
    redirect('cart.php');
}

$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = trim($_POST['address'] ?? '');

    if ($address == '') {
        $error = 'Please enter your delivery address.';
    } else {
        // Place the order inside a transaction: if one book is out of stock, nothing is saved.
        $db->beginTransaction();

        query("INSERT INTO orders (customer_id, address, total, status, paid, created_at) VALUES (?, ?, ?, 'Pending', 0, ?)",
              [$me, $address, $total, date('Y-m-d H:i:s')]);
        $order_id = $db->lastInsertId();

        foreach ($items as $item) {
            // reduce the stock, but only if enough copies are left
            $done = query("UPDATE books SET stock = stock - ? WHERE id = ? AND stock >= ?",
                          [$item['quantity'], $item['id'], $item['quantity']])->rowCount();
            if ($done == 0) {
                $db->rollBack();   // undo everything done above
                flash('Sorry, "' . $item['title'] . '" just went out of stock. Please check your cart.', 'error');
                redirect('cart.php');
            }
            // save the price too, so old orders keep the price that was paid
            query("INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)",
                  [$order_id, $item['id'], $item['quantity'], $item['price']]);
        }

        query("DELETE FROM cart WHERE customer_id = ?", [$me]);
        query("UPDATE customers SET address = ? WHERE id = ?", [$address, $me]);   // remember it for next time
        $db->commit();

        flash("Thank you! Your order #$order_id has been placed.");
        redirect('orders.php');
    }
}

$page_title = 'Checkout';
include 'includes/header.php';
?>

<div class="page-head"><div class="container"><h1>Checkout</h1></div></div>

<section class="section">
    <div class="container cart-layout">
        <form class="panel" method="post">
            <h2>Delivery details</h2>
            <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
            <p><strong><?= e($customer['name']) ?></strong><br><span class="muted"><?= e($customer['phone']) ?> &middot; <?= e($customer['email']) ?></span></p>
            <label class="field">Delivery address
                <textarea name="address" rows="3" required><?= e($_POST['address'] ?? $customer['address']) ?></textarea>
            </label>
            <div class="pay-box"><i class="fa fa-money-bill-wave"></i> <div><strong>Cash on Delivery</strong><br><span class="muted">Pay when the books reach you.</span></div></div>
            <button class="btn btn-block" type="submit">Place order &middot; <?= rupees($total) ?></button>
        </form>

        <div class="panel summary">
            <h2>Your books</h2>
            <?php foreach ($items as $item): ?>
                <p class="summary-line"><span><?= e($item['title']) ?> &times; <?= $item['quantity'] ?></span><span><?= rupees($item['price'] * $item['quantity']) ?></span></p>
            <?php endforeach; ?>
            <p class="summary-line"><span>Delivery</span><span>Free</span></p>
            <p class="summary-line summary-total"><span>Total</span><span><?= rupees($total) ?></span></p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
