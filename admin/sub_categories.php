<?php
// Sub categories: list, add, edit and delete. Each one belongs to a category.
require '../config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($_POST['action'] == 'save') {
        $name = trim($_POST['name']);
        $category_id = (int) $_POST['category_id'];
        if ($name == '' || !$category_id) {
            flash('Please choose a category and enter a name.', 'error');
        } elseif ($id) {
            query("UPDATE sub_categories SET category_id = ?, name = ? WHERE id = ?", [$category_id, $name, $id]);
            flash('Sub category updated.');
        } else {
            query("INSERT INTO sub_categories (category_id, name) VALUES (?, ?)", [$category_id, $name]);
            flash('Sub category added.');
        }
    }

    if ($_POST['action'] == 'delete') {
        $books = query("SELECT COUNT(*) FROM books WHERE sub_category_id = ?", [$id])->fetchColumn();
        if ($books > 0) {
            flash('This sub category still has books. Move them first.', 'error');
        } else {
            query("DELETE FROM sub_categories WHERE id = ?", [$id]);
            flash('Sub category deleted.');
        }
    }
    redirect('sub_categories.php');
}

$edit = query("SELECT * FROM sub_categories WHERE id = ?", [(int) ($_GET['edit'] ?? 0)])->fetch();
$categories = query("SELECT * FROM categories ORDER BY name")->fetchAll();

$subs = query("SELECT s.*, c.name AS category_name,
                      (SELECT COUNT(*) FROM books b WHERE b.sub_category_id = s.id) AS books
               FROM sub_categories s
               JOIN categories c ON c.id = s.category_id
               ORDER BY c.name, s.name")->fetchAll();

$page_title = 'Sub categories';
$active = 'sub_categories.php';
include 'includes/header.php';
?>

<div class="admin-top"><h1>Sub categories</h1></div>

<div class="two-cols">
    <div class="panel table-wrap">
        <table>
            <tr><th>Sub category</th><th>Category</th><th class="num">Books</th><th></th></tr>
            <?php foreach ($subs as $s): ?>
                <tr>
                    <td><strong><?= e($s['name']) ?></strong></td>
                    <td><?= e($s['category_name']) ?></td>
                    <td class="num"><?= $s['books'] ?></td>
                    <td>
                        <div class="row-actions">
                            <a class="btn btn-outline btn-small" href="sub_categories.php?edit=<?= $s['id'] ?>">Edit</a>
                            <form method="post" onsubmit="return confirm('Delete this sub category?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                <button class="link-button" type="submit"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <form class="panel" method="post">
        <h2><?= $edit ? 'Edit sub category' : 'Add a sub category' ?></h2>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
        <label class="field">Category
            <select name="category_id" required>
                <option value="">Choose...</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($edit['category_id'] ?? 0) == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="field">Name <input type="text" name="name" value="<?= e($edit['name'] ?? '') ?>" required></label>
        <button class="btn" type="submit"><?= $edit ? 'Save changes' : 'Add sub category' ?></button>
        <?php if ($edit): ?><a class="btn btn-outline" href="sub_categories.php">Cancel</a><?php endif; ?>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
