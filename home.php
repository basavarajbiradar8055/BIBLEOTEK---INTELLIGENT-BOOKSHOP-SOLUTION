<?php
// price of a book = its price in the inventory table
$price_sql = "(SELECT MIN(price) FROM inventory WHERE product_id = p.id) AS price";

$total_books = $conn->query("SELECT COUNT(*) AS n FROM products WHERE status = 1")->fetch_assoc()['n'];
$total_cats  = $conn->query("SELECT COUNT(*) AS n FROM categories WHERE status = 1")->fetch_assoc()['n'];

// 3 newest books for the picture in the hero
$hero_books = $conn->query("SELECT id, title FROM products WHERE status = 1 ORDER BY date_created DESC LIMIT 3");

// each category with how many books it has
$categories = $conn->query("SELECT c.id, c.category, COUNT(p.id) AS books
                            FROM categories c
                            LEFT JOIN products p ON p.category_id = c.id AND p.status = 1
                            WHERE c.status = 1
                            GROUP BY c.id, c.category
                            ORDER BY c.id");

// best sellers = books with the most copies sold
$best_sellers = $conn->query("SELECT p.*, {$price_sql}, SUM(o.quantity) AS sold
                              FROM order_list o
                              JOIN products p ON p.id = o.product_id
                              WHERE p.status = 1
                              GROUP BY p.id
                              ORDER BY sold DESC, p.title
                              LIMIT 4");

// new arrivals = most recently added books
$new_books = $conn->query("SELECT p.*, {$price_sql} FROM products p WHERE p.status = 1 ORDER BY p.date_created DESC LIMIT 8");

$cat_icons = array('Educational' => 'fa-graduation-cap', 'Fiction' => 'fa-feather-alt', 'Novels' => 'fa-dragon', 'Non-Fiction' => 'fa-seedling');
?>
<!-- Hero -->
<section class="bt-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <p class="bt-eyebrow">Bibliotek bookshop</p>
                <h1 class="bt-hero-title">Find your next favourite book</h1>
                <p class="bt-hero-text">
                    <?php echo $total_books ?> books on programming, data, stories and self-growth.
                    Every book page suggests similar books and what other readers bought.
                </p>
                <form class="bt-hero-search search-form">
                    <input type="search" name="search" placeholder="Search by title or author" aria-label="Search books">
                    <button type="submit"><i class="fa fa-search"></i> <span>Search</span></button>
                </form>
                <div class="bt-hero-stats">
                    <span><b><?php echo $total_books ?></b> books</span>
                    <span><b><?php echo $total_cats ?></b> categories</span>
                    <span><b>Pay</b> on delivery</span>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="bt-hero-stack">
                    <?php $i = 0; while($row = $hero_books->fetch_assoc()): $i++; ?>
                        <img class="stack-<?php echo $i ?>" src="<?php echo book_cover($row['id']) ?>" alt="<?php echo htmlspecialchars($row['title']) ?>">
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What the shop offers -->
<section class="bt-features">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="bt-feature"><i class="fa fa-search"></i>
                    <div><h3>Easy search</h3><p>Find books by title, author or topic.</p></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bt-feature"><i class="fa fa-lightbulb"></i>
                    <div><h3>Smart suggestions</h3><p>See similar books and books often bought together.</p></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bt-feature"><i class="fa fa-shipping-fast"></i>
                    <div><h3>Track your orders</h3><p>Follow every order from packed to delivered.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="bt-section">
    <div class="container">
        <div class="bt-section-head">
            <h2>Browse by category</h2>
            <a href="./?p=view_categories">All categories <i class="fa fa-arrow-right"></i></a>
        </div>
        <div class="row g-3">
            <?php while($cat = $categories->fetch_assoc()): ?>
            <div class="col-6 col-lg-3">
                <a class="bt-cat-card" href="./?p=products&c=<?php echo md5($cat['id']) ?>">
                    <span class="bt-cat-icon"><i class="fa <?php echo isset($cat_icons[$cat['category']]) ? $cat_icons[$cat['category']] : 'fa-book' ?>"></i></span>
                    <h3><?php echo $cat['category'] ?></h3>
                    <p><?php echo $cat['books'] ?> books</p>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Best sellers -->
<?php if($best_sellers->num_rows > 0): ?>
<section class="bt-section bt-section-alt">
    <div class="container">
        <div class="bt-section-head">
            <h2>Best sellers</h2>
            <a href="./?p=products">All books <i class="fa fa-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <?php $card_badge = "Bestseller";
            while($book = $best_sellers->fetch_assoc()) include 'inc/book_card.php';
            $card_badge = ""; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- New arrivals -->
<section class="bt-section">
    <div class="container">
        <div class="bt-section-head">
            <h2>New arrivals</h2>
            <a href="./?p=products&sort=new">See more <i class="fa fa-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <?php while($book = $new_books->fetch_assoc()) include 'inc/book_card.php'; ?>
        </div>
    </div>
</section>
