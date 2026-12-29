<?php
// One book card. Set $book (a row from the books table) before including this file.
// $badge is optional, for example "Bestseller".
?>
<a class="book-card" href="book.php?id=<?= $book['id'] ?>">
    <div class="book-cover">
        <img src="<?= cover_url($book['cover']) ?>" alt="<?= e($book['title']) ?>" loading="lazy">
        <?php if (!empty($badge)): ?><span class="book-badge"><?= e($badge) ?></span><?php endif; ?>
    </div>
    <h3 class="book-title"><?= e($book['title']) ?></h3>
    <p class="book-author"><?= e($book['author']) ?></p>
    <p class="book-price"><?= rupees($book['price']) ?></p>
</a>
