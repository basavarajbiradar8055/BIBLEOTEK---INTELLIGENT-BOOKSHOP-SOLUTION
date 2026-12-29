<?php
// One book: details, copies left, add to cart, and two kinds of suggestions
require 'config.php';

$id = (int) ($_GET['id'] ?? 0);
$book = query("SELECT b.*, s.name AS sub_name, s.category_id, c.name AS category_name
               FROM books b
               JOIN sub_categories s ON s.id = b.sub_category_id
               JOIN categories c ON c.id = s.category_id
               WHERE b.id = ? AND b.active = 1", [$id])->fetch();

if (!$book) {
    flash('That book was not found.', 'error');
    redirect('books.php');
}

// Suggestion 1: "Readers also bought"
// Find every order that has this book (a), then the OTHER books in the same orders (x).
// The book that appears together most often comes first.
$together = query("SELECT b.*, COUNT(*) AS times
                   FROM order_items a
                   JOIN order_items x ON x.order_id = a.order_id AND x.book_id != a.book_id
                   JOIN books b ON b.id = x.book_id
                   WHERE a.book_id = ? AND b.active = 1
                   GROUP BY b.id
                   ORDER BY times DESC, b.title
                   LIMIT 4", [$id])->fetchAll();

// Suggestion 2: "You may also like" - give each book points:
// same author = 3 points, same sub category = 2 points, same category = 1 point.
// In SQL a true comparison is 1 and a false one is 0, so (b.author = ?) * 3 is 3 or 0.
$similar = query("SELECT b.*, (b.author = ?) * 3 + (b.sub_category_id = ?) * 2 + (s.category_id = ?) AS score
                  FROM books b
                  JOIN sub_categories s ON s.id = b.sub_category_id
                  WHERE b.id != ? AND b.active = 1
                    AND (b.author = ? OR b.sub_category_id = ? OR s.category_id = ?)
                  ORDER BY score DESC, b.created_at DESC
                  LIMIT 8",
                 [$book['author'], $book['sub_category_id'], $book['category_id'], $id,
                  $book['author'], $book['sub_category_id'], $book['category_id']])->fetchAll();

// do not show a book twice: remove the ones already in "Readers also bought", keep 4
$shown = array_column($together, 'id');
$also_like = [];
foreach ($similar as $b) {
    if (!in_array($b['id'], $shown) && count($also_like) < 4) {
        $also_like[] = $b;
    }
}

$page_title = $book['title'];
include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <p class="crumbs">
            <a href="index.php">Home</a> /
            <a href="books.php?category=<?= $book['category_id'] ?>"><?= e($book['category_name']) ?></a> /
            <a href="books.php?category=<?= $book['category_id'] ?>&sub=<?= $book['sub_category_id'] ?>"><?= e($book['sub_name']) ?></a>
        </p>

        <div class="detail">
            <img class="detail-cover" src="<?= cover_url($book['cover']) ?>" alt="<?= e($book['title']) ?>">

            <div>
                <span class="tag"><?= e($book['sub_name']) ?></span>
                <h1 class="detail-title"><?= e($book['title']) ?></h1>
                <p class="detail-author">by <?= e($book['author']) ?></p>
                <p class="detail-price"><?= rupees($book['price']) ?></p>

                <?php if ($book['stock'] > 5): ?>
                    <p class="stock stock-ok"><i class="fa fa-check-circle"></i> In stock (<?= $book['stock'] ?> copies)</p>
                <?php elseif ($book['stock'] > 0): ?>
                    <p class="stock stock-low"><i class="fa fa-exclamation-circle"></i> Only <?= $book['stock'] ?> left</p>
                <?php else: ?>
                    <p class="stock stock-out"><i class="fa fa-times-circle"></i> Out of stock</p>
                <?php endif; ?>

                <?php if ($book['stock'] > 0): ?>
                    <?php if (customer_id()): ?>
                        <form class="buy-form" action="cart.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                            <label>Qty <input type="number" name="quantity" value="1" min="1" max="<?= $book['stock'] ?>"></label>
                            <button class="btn" type="submit"><i class="fa fa-cart-plus"></i> Add to cart</button>
                        </form>
                    <?php else: ?>
                        <a class="btn" href="login.php"><i class="fa fa-user"></i> Log in to buy</a>
                    <?php endif; ?>
                <?php endif; ?>

                <h2 class="detail-heading">About this book</h2>
                <p class="detail-text"><?= nl2br(e($book['description'])) ?></p>
                <p class="detail-note"><i class="fa fa-truck"></i> Cash on delivery &middot; Free delivery in Bengaluru</p>
            </div>
        </div>
    </div>
</section>

<?php if ($together): ?>
<section class="section section-cream">
    <div class="container">
        <div class="section-head"><h2>Readers also bought</h2></div>
        <p class="section-note">Books that were in the same orders as this one.</p>
        <div class="book-grid">
            <?php foreach ($together as $book) include 'includes/book_card.php'; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($also_like): ?>
<section class="section">
    <div class="container">
        <div class="section-head"><h2>You may also like</h2></div>
        <p class="section-note">Same author first, then the same sub category, then the same category.</p>
        <div class="book-grid">
            <?php foreach ($also_like as $book) include 'includes/book_card.php'; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
