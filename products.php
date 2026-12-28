<?php
// Book list: all books, one category (?c=), one sub category (?s=) or a search (?search=)
// ($_GET values are already escaped in index.php)
$title = "All Books";
$crumbs = array();
$where = "p.status = 1";

if(isset($_GET['c']) && $_GET['c'] != ''){
    $cat = $conn->query("SELECT * FROM categories WHERE md5(id) = '{$_GET['c']}'")->fetch_assoc();
    if($cat){
        $title = $cat['category'];
        $crumbs[] = array($cat['category'], "./?p=products&c=".$_GET['c']);
    }
    $where .= " AND md5(p.category_id) = '{$_GET['c']}'";
}
if(isset($_GET['s']) && $_GET['s'] != ''){
    $sub = $conn->query("SELECT * FROM sub_categories WHERE md5(id) = '{$_GET['s']}'")->fetch_assoc();
    if($sub){
        $title = $sub['sub_category'];
        $crumbs[] = array($sub['sub_category'], "");
    }
    $where .= " AND md5(p.sub_category_id) = '{$_GET['s']}'";
}
if(isset($_GET['search']) && $_GET['search'] != ''){
    $search = $_GET['search'];
    $title = "Results for \"".htmlspecialchars(stripslashes($search))."\"";
    $where .= " AND (p.title LIKE '%{$search}%' OR p.author LIKE '%{$search}%' OR p.description LIKE '%{$search}%')";
}

// sorting: only these four choices are allowed
$sorts = array(
    'new'   => array('Newest first', 'p.date_created DESC'),
    'low'   => array('Price: low to high', 'price ASC'),
    'high'  => array('Price: high to low', 'price DESC'),
    'title' => array('Title: A to Z', 'p.title ASC'),
);
$sort = (isset($_GET['sort']) && isset($sorts[$_GET['sort']])) ? $_GET['sort'] : 'new';

$books = $conn->query("SELECT p.*, (SELECT MIN(price) FROM inventory WHERE product_id = p.id) AS price
                       FROM products p
                       WHERE {$where}
                       ORDER BY {$sorts[$sort][1]}");

// categories and their sub categories for the side menu
$menu = array();
$cats = $conn->query("SELECT * FROM categories WHERE status = 1 ORDER BY id");
while($c = $cats->fetch_assoc()){
    $c['subs'] = array();
    $subs = $conn->query("SELECT * FROM sub_categories WHERE status = 1 AND parent_id = {$c['id']} ORDER BY sub_category");
    while($s = $subs->fetch_assoc()) $c['subs'][] = $s;
    $menu[] = $c;
}
$current_c = isset($_GET['c']) ? $_GET['c'] : '';
$current_s = isset($_GET['s']) ? $_GET['s'] : '';
?>
<header class="bt-page-head">
    <div class="container">
        <nav class="bt-crumbs">
            <a href="./">Home</a> <span>/</span> <a href="./?p=products">Books</a>
            <?php foreach($crumbs as $crumb): ?>
                <span>/</span> <?php echo $crumb[1] ? '<a href="'.$crumb[1].'">'.$crumb[0].'</a>' : $crumb[0] ?>
            <?php endforeach; ?>
        </nav>
        <h1><?php echo $title ?></h1>
    </div>
</header>

<section class="bt-section pt-4">
    <div class="container">
        <!-- category chips (phones and tablets) -->
        <div class="bt-chips d-lg-none">
            <a href="./?p=products" class="<?php echo $current_c == '' ? 'active' : '' ?>">All</a>
            <?php foreach($menu as $c): ?>
                <a href="./?p=products&c=<?php echo md5($c['id']) ?>" class="<?php echo $current_c == md5($c['id']) ? 'active' : '' ?>"><?php echo $c['category'] ?></a>
            <?php endforeach; ?>
        </div>

        <div class="row g-4">
            <!-- side menu (laptops) -->
            <aside class="col-lg-3 d-none d-lg-block">
                <div class="bt-side">
                    <h2>Categories</h2>
                    <a href="./?p=products" class="bt-side-cat <?php echo $current_c == '' ? 'active' : '' ?>">All books</a>
                    <?php foreach($menu as $c): $c_md5 = md5($c['id']); ?>
                        <a href="./?p=products&c=<?php echo $c_md5 ?>" class="bt-side-cat <?php echo ($current_c == $c_md5 && $current_s == '') ? 'active' : '' ?>"><?php echo $c['category'] ?></a>
                        <?php foreach($c['subs'] as $s): ?>
                            <a href="./?p=products&c=<?php echo $c_md5 ?>&s=<?php echo md5($s['id']) ?>" class="bt-side-sub <?php echo $current_s == md5($s['id']) ? 'active' : '' ?>"><?php echo $s['sub_category'] ?></a>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </div>
            </aside>

            <div class="col-lg-9">
                <div class="bt-toolbar">
                    <span><?php echo $books->num_rows ?> book<?php echo $books->num_rows == 1 ? '' : 's' ?></span>
                    <label>Sort by
                        <select id="sort-select">
                            <?php foreach($sorts as $key => $s): ?>
                                <option value="<?php echo $key ?>" <?php echo $key == $sort ? 'selected' : '' ?>><?php echo $s[0] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                </div>

                <?php if($books->num_rows > 0): ?>
                    <div class="row g-4">
                        <?php while($book = $books->fetch_assoc()) include 'inc/book_card.php'; ?>
                    </div>
                <?php else: ?>
                    <div class="bt-empty">
                        <i class="fa fa-book-open"></i>
                        <p>No books found. Try another search or category.</p>
                        <a href="./?p=products" class="btn bt-btn">See all books</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<script>
    // change the sort and reload the page with ?sort=
    $('#sort-select').change(function(){
        var url = new URL(location.href);
        url.searchParams.set('p', 'products');
        url.searchParams.set('sort', $(this).val());
        location.href = url.toString();
    })
</script>
