<?php
// Add a new book (book_form.php) or edit one (book_form.php?id=5), with a cover picture
require '../config.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$book = $id ? query("SELECT * FROM books WHERE id = ?", [$id])->fetch() : null;
if ($id && !$book) {
    redirect('books.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'title'           => trim($_POST['title']),
        'author'          => trim($_POST['author']),
        'sub_category_id' => (int) $_POST['sub_category_id'],
        'price'           => (float) $_POST['price'],
        'stock'           => (int) $_POST['stock'],
        'description'     => trim($_POST['description']),
        'active'          => isset($_POST['active']) ? 1 : 0,
    ];

    if ($data['title'] == '' || $data['author'] == '') $errors[] = 'Title and author are needed.';
    if (!$data['sub_category_id'])                    $errors[] = 'Please choose a sub category.';
    if ($data['price'] <= 0)                           $errors[] = 'Price must be more than 0.';
    if ($data['stock'] < 0)                            $errors[] = 'Stock cannot be below 0.';

    // check the cover picture, if one was chosen
    $upload = $_FILES['cover'] ?? null;
    $has_upload = $upload && $upload['error'] == UPLOAD_ERR_OK;
    if ($has_upload) {
        $ext = strtolower(pathinfo($upload['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) $errors[] = 'The cover must be a JPG, PNG or WEBP picture.';
        elseif (!getimagesize($upload['tmp_name']))          $errors[] = 'That file is not a picture.';
        elseif ($upload['size'] > 2 * 1024 * 1024)           $errors[] = 'The cover must be smaller than 2 MB.';
    }

    if (!$errors) {
        // named placeholders: :title is filled with $data['title'], and so on
        if ($book) {
            query("UPDATE books SET title = :title, author = :author, sub_category_id = :sub_category_id, price = :price,
                   stock = :stock, description = :description, active = :active WHERE id = :id",
                  $data + ['id' => $id]);
        } else {
            query("INSERT INTO books (title, author, sub_category_id, price, stock, description, active, created_at)
                   VALUES (:title, :author, :sub_category_id, :price, :stock, :description, :active, :created_at)",
                  $data + ['created_at' => date('Y-m-d H:i:s')]);
            $id = $db->lastInsertId();
        }

        // save the cover as uploads/covers/<book id>.<ext>, for example 12.jpg
        if ($has_upload) {
            $file = $id . '.' . $ext;
            move_uploaded_file($upload['tmp_name'], __DIR__ . '/../uploads/covers/' . $file);
            query("UPDATE books SET cover = ? WHERE id = ?", [$file, $id]);
        }

        flash($book ? 'Book updated.' : 'Book added.');
        redirect('books.php');
    }
    $book = array_merge($book ?? [], $data);   // keep what was typed when there is an error
}

// categories, each with its sub categories, for the drop-down list
$categories = query("SELECT * FROM categories ORDER BY name")->fetchAll();
foreach ($categories as $i => $c) {
    $categories[$i]['subs'] = query("SELECT * FROM sub_categories WHERE category_id = ? ORDER BY name", [$c['id']])->fetchAll();
}

$page_title = $id ? 'Edit book' : 'Add a book';
$active = 'books.php';
include 'includes/header.php';
?>

<div class="admin-top">
    <h1><?= $page_title ?></h1>
    <a class="btn btn-outline" href="books.php"><i class="fa fa-arrow-left"></i> Back to books</a>
</div>

<?php foreach ($errors as $err): ?><div class="alert alert-error"><?= e($err) ?></div><?php endforeach; ?>

<!-- enctype="multipart/form-data" is needed to send a file -->
<form class="panel narrow" method="post" enctype="multipart/form-data">
    <div class="form-grid">
        <label class="field full">Title <input type="text" name="title" value="<?= e($book['title'] ?? '') ?>" required></label>
        <label class="field">Author <input type="text" name="author" value="<?= e($book['author'] ?? '') ?>" required></label>
        <label class="field">Sub category
            <select name="sub_category_id" required>
                <option value="">Choose...</option>
                <?php foreach ($categories as $c): ?>
                    <optgroup label="<?= e($c['name']) ?>">
                        <?php foreach ($c['subs'] as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= ($book['sub_category_id'] ?? 0) == $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="field">Price (₹) <input type="number" name="price" min="1" step="1" value="<?= e($book['price'] ?? '') ?>" required></label>
        <label class="field">Copies in stock <input type="number" name="stock" min="0" value="<?= e($book['stock'] ?? 0) ?>" required></label>
        <label class="field full">Description <textarea name="description" rows="5"><?= e($book['description'] ?? '') ?></textarea></label>
        <div class="field full">Cover picture
            <?php if (!empty($book['cover'])): ?><img class="cover-preview" src="<?= cover_url($book['cover'], '../') ?>" alt=""><?php endif; ?>
            <input type="file" name="cover" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <label class="field full"><input type="checkbox" name="active" style="width:auto" <?= ($book['active'] ?? 1) ? 'checked' : '' ?>> Show this book in the shop</label>
    </div>
    <button class="btn" type="submit"><?= $id ? 'Save changes' : 'Add book' ?></button>
</form>

<?php include 'includes/footer.php'; ?>
