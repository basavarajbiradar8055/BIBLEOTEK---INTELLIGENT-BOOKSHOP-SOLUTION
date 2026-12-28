<?php
// One book card. Before including this file, set $book to a row from `products`
// that also has a `price` column. $card_badge is optional (for example "Bestseller").
?>
<div class="col-6 col-md-4 col-lg-3">
    <a class="book-card" href="./?p=view_product&id=<?php echo md5($book['id']) ?>">
        <div class="book-cover">
            <img src="<?php echo book_cover($book['id']) ?>" alt="<?php echo htmlspecialchars($book['title']) ?>" loading="lazy">
            <?php if(!empty($card_badge)): ?>
                <span class="book-badge"><?php echo $card_badge ?></span>
            <?php endif; ?>
        </div>
        <div class="book-info">
            <h3 class="book-title"><?php echo htmlspecialchars(stripslashes($book['title'])) ?></h3>
            <p class="book-author"><?php echo htmlspecialchars(stripslashes($book['author'])) ?></p>
            <p class="book-price"><?php echo rupees($book['price']) ?></p>
        </div>
    </a>
</div>
