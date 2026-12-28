<?php
// One book's page ($_GET['id'] is the md5 of the book id and is already escaped in index.php)
$book = $conn->query("SELECT p.*, c.category, s.sub_category
                      FROM products p
                      LEFT JOIN categories c ON c.id = p.category_id
                      LEFT JOIN sub_categories s ON s.id = p.sub_category_id
                      WHERE md5(p.id) = '{$_GET['id']}' AND p.status = 1")->fetch_assoc();

if(!$book){
    echo '<section class="bt-section"><div class="container bt-empty"><i class="fa fa-book-open"></i>
          <p>This book was not found.</p><a href="./?p=products" class="btn bt-btn">See all books</a></div></section>';
    return;
}
$id = $book['id'];
$stock = $conn->query("SELECT * FROM inventory WHERE product_id = {$id} ORDER BY id LIMIT 1")->fetch_assoc();
// copies left = copies added to stock - copies in orders that are not cancelled (status 4)
$sold = $conn->query("SELECT SUM(ol.quantity) AS sold FROM order_list ol JOIN orders o ON o.id = ol.order_id
                      WHERE ol.product_id = {$id} AND o.status != 4")->fetch_assoc()['sold'];
$available = $stock ? $stock['quantity'] - (int)$sold : 0;

// all pictures of this book (the first one is the cover)
$images = array();
$folder = 'uploads/product_'.$id.'/';
if(is_dir(base_app.$folder)){
    foreach(array_diff(scandir(base_app.$folder), array('.', '..')) as $file){
        $images[] = validate_image($folder.$file);
    }
}

$price_sql = "(SELECT MIN(price) FROM inventory WHERE product_id = p.id) AS price";

// 1) Customers who bought this book also bought: other books from the same orders
$bought_together = $conn->query("SELECT p.*, {$price_sql}, COUNT(*) AS times
                                 FROM order_list a
                                 JOIN order_list b ON b.order_id = a.order_id AND b.product_id != a.product_id
                                 JOIN products p ON p.id = b.product_id
                                 WHERE a.product_id = {$id} AND p.status = 1
                                 GROUP BY p.id
                                 ORDER BY times DESC, p.title
                                 LIMIT 4");
$together = array();
$shown = array($id);
while($row = $bought_together->fetch_assoc()){
    $together[] = $row;
    $shown[] = $row['id'];
}

// 2) You may also like: give each book a score and show the best matches
//    same author = 3 points, same sub category = 2 points, same category = 1 point
$author = $conn->real_escape_string($book['author']);
$similar = $conn->query("SELECT p.*, {$price_sql},
                            (p.author = '{$author}') * 3
                          + (p.sub_category_id = {$book['sub_category_id']}) * 2
                          + (p.category_id = {$book['category_id']}) AS score
                         FROM products p
                         WHERE p.status = 1
                           AND p.id NOT IN (".implode(',', $shown).")
                           AND (p.author = '{$author}' OR p.sub_category_id = {$book['sub_category_id']} OR p.category_id = {$book['category_id']})
                         ORDER BY score DESC, p.date_created DESC
                         LIMIT 4");
?>
<section class="bt-section pt-4">
    <div class="container">
        <nav class="bt-crumbs dark">
            <a href="./">Home</a> <span>/</span>
            <a href="./?p=products&c=<?php echo md5($book['category_id']) ?>"><?php echo $book['category'] ?></a> <span>/</span>
            <a href="./?p=products&c=<?php echo md5($book['category_id']) ?>&s=<?php echo md5($book['sub_category_id']) ?>"><?php echo $book['sub_category'] ?></a>
        </nav>

        <div class="row g-5 align-items-start">
            <div class="col-md-5 col-lg-4">
                <div class="bt-detail-cover">
                    <img id="display-img" src="<?php echo book_cover($id) ?>" alt="<?php echo htmlspecialchars($book['title']) ?>">
                </div>
                <?php if(count($images) > 1): ?>
                <div class="bt-thumbs">
                    <?php foreach($images as $k => $src): ?>
                        <img src="<?php echo $src ?>" class="view-image <?php echo $k == 0 ? 'active' : '' ?>" alt="">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-md-7 col-lg-8">
                <span class="bt-tag"><?php echo $book['sub_category'] ?></span>
                <h1 class="bt-detail-title"><?php echo htmlspecialchars(stripslashes($book['title'])) ?></h1>
                <p class="bt-detail-author">by <a href="./?p=products&search=<?php echo urlencode($book['author']) ?>"><?php echo htmlspecialchars(stripslashes($book['author'])) ?></a></p>

                <?php if($stock): ?>
                    <p class="bt-detail-price"><?php echo rupees($stock['price']) ?></p>
                    <?php if($available <= 0): ?>
                        <p class="bt-stock out"><i class="fa fa-times-circle"></i> Out of stock</p>
                    <?php elseif($available <= 10): ?>
                        <p class="bt-stock low"><i class="fa fa-exclamation-circle"></i> Only <?php echo $available ?> left</p>
                    <?php else: ?>
                        <p class="bt-stock"><i class="fa fa-check-circle"></i> In stock</p>
                    <?php endif; ?>

                    <form id="add-cart" class="bt-cart-form">
                        <input type="hidden" name="price" value="<?php echo $stock['price'] ?>">
                        <input type="hidden" name="inventory_id" value="<?php echo $stock['id'] ?>">
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo max(1, $available) ?>" aria-label="Quantity">
                        <button class="btn bt-btn" type="submit" <?php echo $available <= 0 ? 'disabled' : '' ?>>
                            <i class="fa fa-shopping-cart"></i> Add to cart
                        </button>
                    </form>
                <?php endif; ?>

                <div class="bt-detail-desc"><?php echo stripslashes(html_entity_decode($book['description'])) ?></div>

                <ul class="bt-detail-facts">
                    <li><span>Category</span><?php echo $book['category'] ?></li>
                    <li><span>Type</span><?php echo $book['sub_category'] ?></li>
                    <li><span>Added on</span><?php echo date("d M Y", strtotime($book['date_created'])) ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php if(count($together) > 0): ?>
<section class="bt-section bt-section-alt">
    <div class="container">
        <div class="bt-section-head">
            <h2>Customers who bought this also bought</h2>
        </div>
        <div class="row g-4">
            <?php foreach($together as $book_row){ $book = $book_row; include 'inc/book_card.php'; } ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if($similar->num_rows > 0): ?>
<section class="bt-section">
    <div class="container">
        <div class="bt-section-head">
            <h2>You may also like</h2>
        </div>
        <div class="row g-4">
            <?php while($book = $similar->fetch_assoc()) include 'inc/book_card.php'; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
    $(function(){
        // click a small picture to show it as the big picture
        $('.view-image').click(function(){
            $('#display-img').attr('src', $(this).attr('src'));
            $('.view-image').removeClass('active');
            $(this).addClass('active');
        })

        $('#add-cart').submit(function(e){
            e.preventDefault();
            // customers must log in before adding to the cart
            if('<?php echo $_settings->userdata('id') ?>' <= 0){
                uni_modal("", "login.php");
                return false;
            }
            start_loader();
            $.ajax({
                url: 'classes/Master.php?f=add_to_cart',
                data: $(this).serialize(),
                method: 'POST',
                dataType: 'json',
                error: err => {
                    console.log(err)
                    alert_toast("An error occurred", 'error')
                    end_loader()
                },
                success: function(resp){
                    if(typeof resp == 'object' && resp.status == 'success'){
                        alert_toast("Book added to cart.", 'success')
                        $('#cart-count').text(resp.cart_count)
                    }else{
                        console.log(resp)
                        alert_toast("An error occurred", 'error')
                    }
                    end_loader();
                }
            })
        })
    })
</script>
