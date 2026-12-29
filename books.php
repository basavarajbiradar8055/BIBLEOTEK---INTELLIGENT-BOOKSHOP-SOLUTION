<?php
// Book list: all books, one category, one sub category, or search results. Can be sorted.
require 'config.php';

$category = (int) ($_GET['category'] ?? 0);   // (int) turns anything that is not a number into 0
$sub      = (int) ($_GET['sub'] ?? 0);
$search   = trim($_GET['q'] ?? '');

// sorting: only these choices are allowed (the user cannot send their own SQL)
$sorts = [
    'new'   => ['Newest first', 'b.created_at DESC'],
    'low'   => ['Price: low to high', 'b.price ASC'],
    'high'  => ['Price: high to low', 'b.price DESC'],
    'title' => ['Title: A to Z', 'b.title ASC'],
];
$sort = isset($sorts[$_GET['sort'] ?? '']) ? $_GET['sort'] : 'new';

// build the WHERE part step by step
$where  = "b.active = 1";
$params = [];
$title  = "All Books";

if ($category) {
    $where .= " AND s.category_id = ?";
    $params[] = $category;
    $title = query("SELECT name FROM categories WHERE id = ?", [$category])->fetchColumn() ?: $title;
}
if ($sub) {
    $where .= " AND b.sub_category_id = ?";
    $params[] = $sub;
    $title = query("SELECT name FROM sub_categories WHERE id = ?", [$sub])->fetchColumn() ?: $title;
}
if ($search != '') {
    $where .= " AND (b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $title = 'Results for "' . $search . '"';
}

$books = query("SELECT b.* FROM books b
                JOIN sub_categories s ON s.id = b.sub_category_id
                WHERE $where
                ORDER BY {$sorts[$sort][1]}", $params)->fetchAll();

// side menu: every category with its sub categories
$menu = query("SELECT * FROM categories ORDER BY id")->fetchAll();
foreach ($menu as $i => $cat) {
    $menu[$i]['subs'] = query("SELECT * FROM sub_categories WHERE category_id = ? ORDER BY name", [$cat['id']])->fetchAll();
}

$page_title = $title;
include 'includes/header.php';
?>

<div class="page-head">
    <div class="container">
        <p class="crumbs"><a href="index.php">Home</a> / <a href="books.php">Books</a></p>
        <h1><?= e($title) ?></h1>
    </div>
</div>

<section class="section">
    <div class="container list-layout">
        <aside class="side-menu">
            <h2>Categories</h2>
            <a href="books.php" class="<?= !$category && !$sub ? 'active' : '' ?>">All books</a>
            <?php foreach ($menu as $cat): ?>
                <a href="books.php?category=<?= $cat['id'] ?>" class="side-cat <?= $category == $cat['id'] && !$sub ? 'active' : '' ?>"><?= e($cat['name']) ?></a>
                <?php foreach ($cat['subs'] as $s): ?>
                    <a href="books.php?category=<?= $cat['id'] ?>&sub=<?= $s['id'] ?>" class="side-sub <?= $sub == $s['id'] ? 'active' : '' ?>"><?= e($s['name']) ?></a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </aside>

        <div>
            <form class="toolbar" method="get">
                <span><?= count($books) ?> book<?= count($books) == 1 ? '' : 's' ?></span>
                <!-- keep the current filters when the sort changes -->
                <input type="hidden" name="category" value="<?= $category ?: '' ?>">
                <input type="hidden" name="sub" value="<?= $sub ?: '' ?>">
                <input type="hidden" name="q" value="<?= e($search) ?>">
                <label>Sort by
                    <select name="sort" onchange="this.form.submit()">
                        <?php foreach ($sorts as $key => $s): ?>
                            <option value="<?= $key ?>" <?= $key == $sort ? 'selected' : '' ?>><?= $s[0] ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </form>

            <?php if ($books): ?>
                <div class="book-grid">
                    <?php foreach ($books as $book) include 'includes/book_card.php'; ?>
                </div>
            <?php else: ?>
                <div class="empty"><i class="fa fa-book-open"></i><p>No books found.</p><a class="btn" href="books.php">See all books</a></div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
