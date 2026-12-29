<?php
// Categories: list, add, edit and delete (on one page)
require '../config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) ($_POST['id'] ?? 0);

    if ($_POST['action'] == 'save') {
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        if ($name == '') {
            flash('Please enter a name.', 'error');
        } elseif ($id) {
            query("UPDATE categories SET name = ?, description = ? WHERE id = ?", [$name, $description, $id]);
            flash('Category updated.');
        } else {
            query("INSERT INTO categories (name, description) VALUES (?, ?)", [$name, $description]);
            flash('Category added.');
        }
    }

    if ($_POST['action'] == 'delete') {
        // a category can only be deleted when it has no sub categories (the foreign key also stops it)
        $subs = query("SELECT COUNT(*) FROM sub_categories WHERE category_id = ?", [$id])->fetchColumn();
        if ($subs > 0) {
            flash('This category still has sub categories. Move or delete them first.', 'error');
        } else {
            query("DELETE FROM categories WHERE id = ?", [$id]);
            flash('Category deleted.');
        }
    }
    redirect('categories.php');
}

// ?edit=3 fills the form with category 3
$edit = query("SELECT * FROM categories WHERE id = ?", [(int) ($_GET['edit'] ?? 0)])->fetch();

$categories = query("SELECT c.*,
                            (SELECT COUNT(*) FROM sub_categories s WHERE s.category_id = c.id) AS subs,
                            (SELECT COUNT(*) FROM books b JOIN sub_categories s ON s.id = b.sub_category_id WHERE s.category_id = c.id) AS books
                     FROM categories c ORDER BY c.id")->fetchAll();

$page_title = 'Categories';
$active = 'categories.php';
include 'includes/header.php';
?>

<div class="admin-top"><h1>Categories</h1></div>

<div class="two-cols">
    <div class="panel table-wrap">
        <table>
            <tr><th>Name</th><th>Description</th><th class="num">Sub categories</th><th class="num">Books</th><th></th></tr>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><strong><?= e($c['name']) ?></strong></td>
                    <td class="muted"><?= e($c['description']) ?></td>
                    <td class="num"><?= $c['subs'] ?></td>
                    <td class="num"><?= $c['books'] ?></td>
                    <td>
                        <div class="row-actions">
                            <a class="btn btn-outline btn-small" href="categories.php?edit=<?= $c['id'] ?>">Edit</a>
                            <form method="post" onsubmit="return confirm('Delete this category?')">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                <button class="link-button" type="submit"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <form class="panel" method="post">
        <h2><?= $edit ? 'Edit category' : 'Add a category' ?></h2>
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
        <label class="field">Name <input type="text" name="name" value="<?= e($edit['name'] ?? '') ?>" required></label>
        <label class="field">Description <textarea name="description" rows="3"><?= e($edit['description'] ?? '') ?></textarea></label>
        <button class="btn" type="submit"><?= $edit ? 'Save changes' : 'Add category' ?></button>
        <?php if ($edit): ?><a class="btn btn-outline" href="categories.php">Cancel</a><?php endif; ?>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
