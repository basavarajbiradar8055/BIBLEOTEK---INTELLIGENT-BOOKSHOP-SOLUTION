</main>

<footer class="footer">
    <div class="container footer-grid">
        <div>
            <a class="footer-brand" href="index.php">Bibliotek</a>
            <p>An online bookshop for students and readers: programming and data books, Indian and world classics, novels and self-help.</p>
        </div>
        <div>
            <h3>Shop</h3>
            <a href="books.php">All books</a>
            <a href="books.php?sort=new">New arrivals</a>
            <a href="about.php">About us</a>
        </div>
        <div>
            <h3>My account</h3>
            <?php if (customer_id()): ?>
                <a href="orders.php">My orders</a>
                <a href="cart.php">My cart</a>
                <a href="logout.php">Log out</a>
            <?php else: ?>
                <a href="login.php">Log in</a>
                <a href="register.php">Create an account</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="container footer-bottom">&copy; <?= date('Y') ?> Bibliotek &middot; Project by Basavaraj Biradar</div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
