<nav class="navbar navbar-expand-lg bt-nav sticky-top">
    <div class="container">
        <a class="navbar-brand" href="./">
            <img src="<?php echo validate_image($_settings->info('logo')) ?>" alt="" width="34" height="34">
            <?php echo $_settings->info('short_name') ?>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Open menu">
            <i class="fa fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item"><a class="nav-link" href="./">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="./?p=products">Books</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="catMenu" role="button" data-toggle="dropdown" aria-expanded="false">Categories</a>
                    <div class="dropdown-menu bt-dropdown" aria-labelledby="catMenu">
                        <?php
                        $cat_qry = $conn->query("SELECT * FROM categories WHERE status = 1 ORDER BY id");
                        while($crow = $cat_qry->fetch_assoc()):
                            $sub_qry = $conn->query("SELECT * FROM sub_categories WHERE status = 1 AND parent_id = {$crow['id']} ORDER BY sub_category");
                        ?>
                            <a class="dropdown-item bt-dd-cat" href="./?p=products&c=<?php echo md5($crow['id']) ?>"><?php echo $crow['category'] ?></a>
                            <?php while($srow = $sub_qry->fetch_assoc()): ?>
                                <a class="dropdown-item bt-dd-sub" href="./?p=products&c=<?php echo md5($crow['id']) ?>&s=<?php echo md5($srow['id']) ?>"><?php echo $srow['sub_category'] ?></a>
                            <?php endwhile; ?>
                        <?php endwhile; ?>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="./?p=view_categories">All categories</a>
                    </div>
                </li>
                <li class="nav-item"><a class="nav-link" href="./?p=about">About</a></li>
            </ul>

            <form class="bt-nav-search search-form" role="search">
                <input type="search" name="search" placeholder="Search books" aria-label="Search books"
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars(stripslashes($_GET['search'])) : "" ?>">
                <button type="submit" aria-label="Search"><i class="fa fa-search"></i></button>
            </form>

            <div class="bt-nav-user">
                <?php if(!isset($_SESSION['userdata']['id'])): ?>
                    <button class="btn bt-btn-outline" id="login-btn" type="button"><i class="fa fa-user"></i> Login</button>
                <?php else:
                    $count = $conn->query("SELECT SUM(quantity) AS items FROM `cart` WHERE client_id = ".$_settings->userdata('id'))->fetch_assoc()['items'];
                ?>
                    <a class="bt-cart-link" href="./?p=cart" aria-label="Cart">
                        <i class="fa fa-shopping-cart"></i>
                        <span id="cart-count"><?php echo $count > 0 ? $count : 0 ?></span>
                    </a>
                    <a class="bt-account-link" href="./?p=my_account">Hi, <?php echo $_settings->userdata('firstname') ?></a>
                    <a class="bt-logout-link" href="logout.php" title="Log out"><i class="fa fa-sign-out-alt"></i></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
<script>
    $(function(){
        $('#login-btn').click(function(){
            uni_modal("", "login.php")
        })
        // every search box on the page opens the book list with ?search=
        $('.search-form').submit(function(e){
            e.preventDefault()
            var text = $(this).find('[name="search"]').val().trim()
            if(text != '')
                location.href = './?p=products&search=' + encodeURIComponent(text)
        })
    })
</script>
