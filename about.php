<?php
// About page
require 'config.php';
$page_title = 'About';

$books      = query("SELECT COUNT(*) FROM books WHERE active = 1")->fetchColumn();
$categories = query("SELECT COUNT(*) FROM categories")->fetchColumn();

include 'includes/header.php';
?>

<div class="page-head"><div class="container"><h1>About Bibliotek</h1></div></div>

<section class="section">
    <div class="container narrow about">
        <p class="lead">Bibliotek is an online bookshop. Readers can find a book in seconds, see what other readers bought,
            and order with Cash on Delivery. The shop owner manages books, stock and orders from one admin panel.</p>

        <div class="about-stats">
            <div><strong><?= $books ?></strong><span>books</span></div>
            <div><strong><?= $categories ?></strong><span>categories</span></div>
            <div><strong>COD</strong><span>payment</span></div>
        </div>

        <h2>What you can do</h2>
        <ul class="tick-list">
            <li>Search by title or author, browse categories and sort by price, title or newest.</li>
            <li>See how many copies are left before you buy.</li>
            <li>Add books to a cart, place an order and follow it: Pending, Packed, Shipped, Delivered.</li>
            <li>Cancel an order while it is still Pending. The books go back into stock.</li>
        </ul>

        <h2>How the suggestions work</h2>
        <p>Every book page has two lists, both made with SQL from the shop's own data:</p>
        <ul class="tick-list">
            <li><strong>Readers also bought</strong>: other books that were in the same orders as this book. The pair that was bought together most often comes first.</li>
            <li><strong>You may also like</strong>: each book gets points. Same author 3, same sub category 2, same category 1. The highest score comes first.</li>
        </ul>

        <h2>The project</h2>
        <p>Built with PHP, MySQL, HTML, CSS and a few lines of JavaScript, without a framework, so every page is easy to read.
            Made by Basavaraj Biradar. The book covers are simple designs made for this project, not the publishers' covers.</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
