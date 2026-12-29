<?php
// Shopping cart: add a book, change the quantity, remove a book, and show the cart
require 'config.php';
require_customer();
$me = customer_id();

// ---------- actions (the forms send POST requests) ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action == 'add') {
        $book_id  = (int) $_POST['book_id'];
        $quantity = max(1, (int) $_POST['quantity']);
        $book = query("SELECT * FROM books WHERE id = ? AND active = 1", [$book_id])->fetch();
        $in_cart = query("SELECT * FROM cart WHERE customer_id = ? AND book_id = ?", [$me, $book_id])->fetch();
        $already = $in_cart ? $in_cart['quantity'] : 0;

        if (!$book) {
            flash('That book is not available.', 'error');
        } elseif ($already + $quantity > $book['stock']) {
            flash('Sorry, only ' . $book['stock'] . ' copies of "' . $book['title'] . '" are in stock.', 'error');
        } elseif ($in_cart) {
            // the book is already in the cart: just increase the quantity
            query("UPDATE cart SET quantity = quantity + ? WHERE id = ?", [$quantity, $in_cart['id']]);
            flash('"' . $book['title'] . '" added to your cart.');
        } else {
            query("INSERT INTO cart (customer_id, book_id, quantity) VALUES (?, ?, ?)", [$me, $book_id, $quantity]);
            flash('"' . $book['title'] . '" added to your cart.');
        }
    }

    if ($action == 'update') {
        $quantity = (int) $_POST['quantity'];
        if ($quantity < 1) {
            query("DELETE FROM cart WHERE id = ? AND customer_id = ?", [$_POST['cart_id'], $me]);
        } else {
            query("UPDATE cart SET quantity = ? WHERE id = ? AND customer_id = ?", [$quantity, $_POST['cart_id'], $me]);
        }
    }

    if ($action == 'remove') {
        // "AND customer_id = ?" makes sure a customer can only change their own cart
        query("DELETE FROM cart WHERE id = ? AND customer_id = ?", [$_POST['cart_id'], $me]);
        flash('Book removed from your cart.');
    }

    redirect('cart.php');   // reload the page so the form is not sent twice
}

// ---------- show the cart ----------
$items = query("SELECT cart.id AS cart_id, cart.quantity, b.id, b.title, b.author, b.price, b.stock, b.cover, b.active
                FROM cart
                JOIN books b ON b.id = cart.book_id
                WHERE cart.customer_id = ?
                ORDER BY cart.id", [$me])->fetchAll();

$total = 0;
$can_checkout = count($items) > 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
    if (!$item['active'] || $item['quantity'] > $item['stock']) {
        $can_checkout = false;   // a book in the cart is no longer available in that number
    }
}

$page_title = 'My cart';
include 'includes/header.php';
?>

<div class="page-head"><div class="container"><h1>My cart</h1></div></div>

<section class="section">
    <div class="container">
        <?php if (!$items): ?>
            <div class="empty"><i class="fa fa-shopping-cart"></i><p>Your cart is empty.</p><a class="btn" href="books.php">Browse books</a></div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="panel">
                    <?php foreach ($items as $item): ?>
                        <div class="cart-row">
                            <a href="book.php?id=<?= $item['id'] ?>"><img src="<?= cover_url($item['cover']) ?>" alt=""></a>
                            <div class="cart-info">
                                <a class="cart-title" href="book.php?id=<?= $item['id'] ?>"><?= e($item['title']) ?></a>
                                <p class="muted"><?= e($item['author']) ?> &middot; <?= rupees($item['price']) ?> each</p>
                                <?php if (!$item['active'] || $item['stock'] == 0): ?>
                                    <p class="text-error">No longer available. Please remove it.</p>
                                <?php elseif ($item['quantity'] > $item['stock']): ?>
                                    <p class="text-error">Only <?= $item['stock'] ?> left. Please lower the quantity.</p>
                                <?php endif; ?>
                                <div class="cart-actions">
                                    <form method="post">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="0" max="<?= max($item['stock'], 1) ?>" onchange="this.form.submit()">
                                    </form>
                                    <form method="post">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                        <button class="link-button" type="submit"><i class="fa fa-trash"></i> Remove</button>
                                    </form>
                                </div>
                            </div>
                            <p class="cart-amount"><?= rupees($item['price'] * $item['quantity']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="panel summary">
                    <h2>Order summary</h2>
                    <p class="summary-line"><span>Books</span><span><?= array_sum(array_column($items, 'quantity')) ?></span></p>
                    <p class="summary-line"><span>Delivery</span><span>Free</span></p>
                    <p class="summary-line summary-total"><span>Total</span><span><?= rupees($total) ?></span></p>
                    <?php if ($can_checkout): ?>
                        <a class="btn btn-block" href="checkout.php">Checkout <i class="fa fa-arrow-right"></i></a>
                    <?php else: ?>
                        <p class="text-error">Fix the books marked in red to continue.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
