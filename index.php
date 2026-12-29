<?php
// Home page: search box, categories, best sellers and new arrivals
require 'config.php';
$page_title = 'Home';

$total_books = query("SELECT COUNT(*) FROM books WHERE active = 1")->fetchColumn();

// each category with the number of books in it
$categories = query("SELECT c.id, c.name, COUNT(b.id) AS book_count
                     FROM categories c
                     LEFT JOIN sub_categories s ON s.category_id = c.id
                     LEFT JOIN books b ON b.sub_category_id = s.id AND b.active = 1
                     GROUP BY c.id, c.name
                     ORDER BY c.id")->fetchAll();

// best sellers = most copies sold (cancelled orders are not counted)
$best_sellers = query("SELECT b.*, SUM(oi.quantity) AS sold
                       FROM order_items oi
                       JOIN orders o ON o.id = oi.order_id
                       JOIN books b ON b.id = oi.book_id
                       WHERE o.status != 'Cancelled' AND b.active = 1
                       GROUP BY b.id
                       ORDER BY sold DESC, b.title
                       LIMIT 4")->fetchAll();

// new arrivals = latest books added
$new_books = query("SELECT * FROM books WHERE active = 1 ORDER BY created_at DESC LIMIT 8")->fetchAll();

$icons = ['Educational' => 'fa-graduation-cap', 'Fiction' => 'fa-feather-alt', 'Novels' => 'fa-dragon', 'Non-Fiction' => 'fa-seedling'];

include 'includes/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">Bibliotek bookshop</p>
            <h1>Find your next favourite book</h1>
            <p class="hero-text"><?= $total_books ?> books on programming, data, stories and self-growth.
                Every book page suggests similar books and what other readers bought.</p>
            <form class="hero-search" action="books.php" method="get">
                <input type="search" name="q" placeholder="Search by title or author">
                <button type="submit"><i class="fa fa-search"></i> Search</button>
            </form>
        </div>
        <div class="hero-books">
            <?php foreach (array_slice($new_books, 0, 3) as $i => $book): ?>
                <img class="hero-book-<?= $i + 1 ?>" src="<?= cover_url($book['cover']) ?>" alt="<?= e($book['title']) ?>">
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>Browse by category</h2></div>
        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
                <a class="category-card" href="books.php?category=<?= $cat['id'] ?>">
                    <span class="category-icon"><i class="fa <?= $icons[$cat['name']] ?? 'fa-book' ?>"></i></span>
                    <h3><?= e($cat['name']) ?></h3>
                    <p><?= $cat['book_count'] ?> books</p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($best_sellers): ?>
<section class="section section-cream">
    <div class="container">
        <div class="section-head"><h2>Best sellers</h2><a href="books.php">All books <i class="fa fa-arrow-right"></i></a></div>
        <div class="book-grid">
            <?php $badge = 'Bestseller';
            foreach ($best_sellers as $book) include 'includes/book_card.php';
            $badge = ''; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="section-head"><h2>New arrivals</h2><a href="books.php?sort=new">See more <i class="fa fa-arrow-right"></i></a></div>
        <div class="book-grid">
            <?php foreach ($new_books as $book) include 'includes/book_card.php'; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
