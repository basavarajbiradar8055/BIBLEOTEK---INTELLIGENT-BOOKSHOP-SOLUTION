<?php
// =========================================================
// config.php - included at the top of every page
// 1) database settings and connection
// 2) small helper functions used everywhere
// =========================================================

session_start();
date_default_timezone_set('Asia/Kolkata');

// ---------- 1) database ----------
$DB_HOST = 'localhost';
$DB_NAME = 'bibliotek_shop';
$DB_USER = 'root';
$DB_PASS = '';          // XAMPP's MySQL has no password by default

try {
    $db = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);        // show SQL errors
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);   // rows as ['column' => value]
} catch (PDOException $e) {
    die("Could not connect to the database. Start MySQL in XAMPP and open setup.php once.");
}

// Run a query with ? placeholders and return the statement.
// The values are sent separately from the SQL, so they cannot change the query (no SQL injection).
// Example: query("SELECT * FROM books WHERE id = ?", [5])->fetch();
function query($sql, $params = []) {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

// ---------- 2) helpers ----------

// Make text safe to print inside HTML (stops <script> tags from running)
function e($text) {
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

// 1299 -> ₹1,299
function rupees($amount) {
    return '₹' . number_format($amount);
}

// Path of a book's cover picture. Admin pages pass '../' because they are one folder deeper.
function cover_url($cover, $prefix = '') {
    if ($cover && file_exists(__DIR__ . '/uploads/covers/' . $cover)) {
        return $prefix . 'uploads/covers/' . $cover;
    }
    return $prefix . 'assets/img/no-cover.svg';
}

// Go to another page and stop this one
function redirect($url) {
    header("Location: $url");
    exit;
}

// A one-time message shown on the next page (for example "Book added to cart")
function flash($message, $type = 'success') {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert alert-' . $f['type'] . '">' . e($f['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}

// The logged-in customer's id, or null when nobody is logged in
function customer_id() {
    return $_SESSION['customer_id'] ?? null;
}

// Pages like cart and checkout call this: visitors must log in first
function require_customer() {
    if (!customer_id()) {
        flash('Please log in first.', 'error');
        redirect('login.php');
    }
}

// Every admin page calls this first. Admins and customers use different session keys,
// so a customer login can never open the admin panel.
function require_admin() {
    if (empty($_SESSION['admin_id'])) {
        redirect('login.php');
    }
}

// The order steps, in order. 'Cancelled' is kept apart.
$ORDER_STEPS = ['Pending', 'Packed', 'Shipped', 'Delivered'];

// Cancel an order and put its books back in stock.
// A transaction makes the steps happen together: all of them or none of them.
function cancel_order($order_id) {
    global $db;
    $db->beginTransaction();
    $items = query("SELECT book_id, quantity FROM order_items WHERE order_id = ?", [$order_id])->fetchAll();
    foreach ($items as $item) {
        query("UPDATE books SET stock = stock + ? WHERE id = ?", [$item['quantity'], $item['book_id']]);
    }
    query("UPDATE orders SET status = 'Cancelled' WHERE id = ?", [$order_id]);
    $db->commit();
}
