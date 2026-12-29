<?php
// Books: list with search and filters. Hide or show a book.
require '../config.php';
require_admin();

// hide / show a book. Books are never deleted, because old orders still point to them.
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    query("UPDATE books SET active = 1 - active WHERE id = ?", [(int) $_POST['id']]);   // 1 becomes 0, 0 becomes 1
    flash('Book updated.');
    redirect('books.php');
}

$search = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? '';

$where  = "1 = 1";   // always true, so we can add "AND ..." parts below
$params = [];
if ($search != '') {
    $where .= " AND (b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($filter == 'low')    $where .= " AND b.active = 1 AND b.stock <= 5";
if ($filter == 'hidden') $where .= " AND b.active = 0";

$books = query("SELECT b.*, s.name AS sub_name, c.name AS category_name,
                       (SELECT COALESCE(SUM(oi.quantity), 0) FROM order_items oi JOIN orders o ON o.id = oi.order_id
                        WHERE oi.book_id = b.id AND o.status != 'Cancelled') AS sold
                FROM books b
                JOIN sub_categories s ON s.id = b.sub_category_id
                JOIN categories c ON c.id = s.category_id
                WHERE $where
                ORDER BY b.title", $params)->fetchAll();

$page_title = 'Books';
$active = 'books.php';
include 'includes/header.php';
?>

<div class="admin-top">
    <h1>Books</h1>
    <a class="btn" href="book_form.php"><i class="fa fa-plus"></i> Add a book</a>
</div>

<div class="chips">
    <a href="books.php" class="<?= $filter == '' ? 'active' : '' ?>">All</a>
    <a href="books.php?filter=low" class="<?= $filter == 'low' ? 'active' : '' ?>">Low stock</a>
    <a href="books.php?filter=hidden" class="<?= $filter == 'hidden' ? 'active' : '' ?>">Hidden</a>
</div>

<form class="filters" method="get">
    <input type="hidden" name="filter" value="<?= e($filter) ?>">
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Title or author">
    <button class="btn btn-small" type="submit"><i class="fa fa-search"></i> Search</button>
</form>

<div class="panel table-wrap">
    <table>
        <tr><th></th><th>Book</th><th>Category</th><th class="num">Price</th><th class="num">Stock</th><th class="num">Sold</th><th>Shown</th><th></th></tr>
        <?php foreach ($books as $b): ?>
            <tr>
                <td><img class="thumb" src="<?= cover_url($b['cover'], '../') ?>" alt=""></td>
                <td><strong><?= e($b['title']) ?></strong><br><span class="muted"><?= e($b['author']) ?></span></td>
                <td><?= e($b['category_name']) ?> / <?= e($b['sub_name']) ?></td>
                <td class="num"><?= rupees($b['price']) ?></td>
                <td class="num <?= $b['stock'] <= 5 ? 'low' : '' ?>"><?= $b['stock'] ?></td>
                <td class="num"><?= $b['sold'] ?></td>
                <td><?= $b['active'] ? 'Yes' : '<span class="muted">Hidden</span>' ?></td>
                <td>
                    <div class="row-actions">
                        <a class="btn btn-outline btn-small" href="book_form.php?id=<?= $b['id'] ?>">Edit</a>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $b['id'] ?>">
                            <button class="link-button" type="submit"><?= $b['active'] ? 'Hide' : 'Show' ?></button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$books): ?><tr><td colspan="8" class="muted">No books found.</td></tr><?php endif; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
