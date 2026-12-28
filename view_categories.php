<?php
// All categories with their sub categories and how many books each has
$cat_icons = array('Educational' => 'fa-graduation-cap', 'Fiction' => 'fa-feather-alt', 'Novels' => 'fa-dragon', 'Non-Fiction' => 'fa-seedling');
$categories = $conn->query("SELECT c.*, COUNT(p.id) AS books
                            FROM categories c
                            LEFT JOIN products p ON p.category_id = c.id AND p.status = 1
                            WHERE c.status = 1
                            GROUP BY c.id
                            ORDER BY c.id");
?>
<header class="bt-page-head">
    <div class="container">
        <nav class="bt-crumbs"><a href="./">Home</a> <span>/</span> Categories</nav>
        <h1>All Categories</h1>
    </div>
</header>

<section class="bt-section pt-4">
    <div class="container">
        <div class="row g-4">
            <?php while($cat = $categories->fetch_assoc()):
                $subs = $conn->query("SELECT * FROM sub_categories WHERE status = 1 AND parent_id = {$cat['id']} ORDER BY sub_category");
            ?>
            <div class="col-md-6">
                <div class="bt-cat-big">
                    <span class="bt-cat-icon"><i class="fa <?php echo isset($cat_icons[$cat['category']]) ? $cat_icons[$cat['category']] : 'fa-book' ?>"></i></span>
                    <div>
                        <h2><a href="./?p=products&c=<?php echo md5($cat['id']) ?>"><?php echo $cat['category'] ?></a></h2>
                        <p class="text-muted mb-2"><?php echo $cat['books'] ?> books</p>
                        <p><?php echo strip_tags(stripslashes(html_entity_decode($cat['description']))) ?></p>
                        <div class="bt-sub-chips">
                            <?php while($sub = $subs->fetch_assoc()): ?>
                                <a href="./?p=products&c=<?php echo md5($cat['id']) ?>&s=<?php echo md5($sub['id']) ?>"><?php echo $sub['sub_category'] ?></a>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
