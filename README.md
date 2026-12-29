# Bibliotek: Online Bookshop (PHP + MySQL)

Bibliotek is an online bookshop. Customers search for books, add them to a cart and order with Cash on Delivery.
The shop owner manages books, stock, orders and sales from an admin panel.

The code is plain PHP, MySQL, HTML and CSS, with no framework and no template, so every page can be read from top to bottom.

![Home page](Images/home.jpg)

| Book page with suggestions | Admin dashboard |
|---|---|
| ![Book page](Images/book.jpg) | ![Admin dashboard](Images/dashboard.jpg) |

![On a phone](Images/phone.jpg)

---

## Features

**Customer website**
- Home page with a search box, categories, best sellers and new arrivals
- Book list by category or sub category, search by title or author, sort by price, title or newest
- Book page showing the copies left, with two kinds of suggestions:
  - **Readers also bought**: books that were in the same orders
  - **You may also like**: same author, then same sub category, then same category
- Register, log in and log out
- Cart: add, change the quantity, remove
- Checkout with Cash on Delivery; the stock goes down when an order is placed
- My orders: follow each order (Pending → Packed → Shipped → Delivered) and cancel it while it is Pending
- Works on phones, tablets and laptops

**Admin panel** (`/admin`)
- Dashboard: books, copies in stock, low stock, customers, pending orders and total sales. Each box opens its page.
- Books: add, edit, hide or show, with a cover picture upload
- Categories and sub categories: add, edit, delete
- Orders: filter by status, search, open an order and change its status
- Customers: number of orders and money spent
- Sales report between two dates: print it or download it as CSV (opens in Excel)

---

## Technologies

| Part | Used |
|---|---|
| Server side | PHP 8 with PDO (prepared statements) |
| Database | MySQL / MariaDB (XAMPP) |
| Pages | HTML and one CSS file (no Bootstrap) |
| JavaScript | A few lines, only to open the menu on phones |
| Icons | Font Awesome 5 (free) |

---

## How to Run (XAMPP on Windows)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this project folder to `C:\xampp\htdocs\bibliotek`.
3. Open **http://localhost/bibliotek/setup.php** once. It creates the database `bibliotek_shop` with the sample books.
4. Open the shop: **http://localhost/bibliotek/**

| Login | Username / email | Password |
|---|---|---|
| Customer | rahul@example.com | rahul123 |
| Admin (http://localhost/bibliotek/admin/) | admin | admin123 |

You can also import `database/bibliotek.sql` in phpMyAdmin instead of running setup.php.
If your MySQL has a password, change `$DB_PASS` in `config.php` and `setup.php`.

---

## Database (8 tables)

```mermaid
erDiagram
    categories ||--o{ sub_categories : has
    sub_categories ||--o{ books : has
    customers ||--o{ cart : has
    books ||--o{ cart : "is in"
    customers ||--o{ orders : places
    orders ||--|{ order_items : contains
    books ||--o{ order_items : "is in"
```

| Table | What it keeps |
|---|---|
| `admins` | Admin username, password hash, name |
| `customers` | Name, email, password hash, phone, address |
| `categories` | Main groups, for example Fiction |
| `sub_categories` | Groups inside a category, for example Historical. `category_id` → categories |
| `books` | Title, author, description, price, stock, cover, shown or hidden. `sub_category_id` → sub_categories |
| `cart` | Books a customer added but did not order yet |
| `orders` | One row per order: customer, address, total, status, paid |
| `order_items` | The books in each order, with the quantity and the price paid |

All links between tables are **FOREIGN KEYs**, so MySQL itself stops mistakes, for example deleting a category that still has sub categories.

---

## Project Structure

```
bibliotek/
├── config.php            database connection + helper functions (every page includes it)
├── setup.php             creates the database the first time
├── index.php             home page
├── books.php             book list: category, sub category, search, sort
├── book.php              one book + "Readers also bought" + "You may also like"
├── cart.php              add / change / remove books in the cart
├── checkout.php          place the order (transaction, stock goes down)
├── orders.php            my orders + cancel
├── login.php  register.php  logout.php  about.php
├── includes/
│   ├── header.php        top menu (used by every shop page)
│   ├── footer.php
│   └── book_card.php     one book card (used in every book grid)
├── admin/
│   ├── index.php         dashboard
│   ├── books.php         book list, hide / show
│   ├── book_form.php     add or edit a book, upload a cover
│   ├── categories.php    sub_categories.php
│   ├── orders.php        order.php (one order, change status)
│   ├── customers.php     sales.php (report, print, CSV)
│   ├── login.php  logout.php
│   └── includes/         admin header (sidebar menu) and footer
├── assets/               style.css, main.js, icons, logo
├── uploads/covers/       book cover pictures (1.jpg, 2.jpg ...)
└── database/bibliotek.sql   tables + sample data
```

---

## How It Works

**1. Every page starts with `require 'config.php';`**
It starts the session, connects to MySQL with PDO and gives small helper functions:
`query()` runs SQL safely, `e()` makes text safe to show, `rupees()` shows ₹1,299, `flash()` shows a one-time message.

**2. No SQL injection: prepared statements**
Values are never put inside the SQL text. They are sent separately with `?`:
```php
query("SELECT * FROM customers WHERE email = ?", [$email]);
```

**3. Passwords are hashed**
`password_hash()` saves a one-way hash. At login, `password_verify()` checks the typed password against it. The real password is never stored.

**4. Customers and admins are separate**
They are in different tables and use different session keys (`customer_id` and `admin_id`).
Every admin page calls `require_admin()` first, so a customer login can never open the admin panel.

**5. Placing an order is a transaction** (`checkout.php`)
```
start transaction
  insert the order
  for each book in the cart:
      UPDATE books SET stock = stock - qty WHERE id = ? AND stock >= qty
      if no row changed → not enough copies → ROLLBACK (nothing is saved)
      insert the book into order_items (with today's price)
  empty the cart
commit
```
`AND stock >= qty` makes sure the stock can never go below zero, even if two people buy the last copy at the same time.

**6. Cancelling gives the stock back** (`cancel_order()` in config.php)
Used by both the customer (while Pending) and the admin. It adds each book's quantity back to `stock` and sets the status to Cancelled, also inside a transaction.

**7. The suggestions are SQL** (`book.php`)

*Readers also bought*: join `order_items` with itself. Rows `a` are orders that have this book; rows `x` are the other books in those same orders. The book bought together most often comes first.
```sql
SELECT b.*, COUNT(*) AS times
FROM order_items a
JOIN order_items x ON x.order_id = a.order_id AND x.book_id != a.book_id
JOIN books b ON b.id = x.book_id
WHERE a.book_id = ?
GROUP BY b.id
ORDER BY times DESC
LIMIT 4
```
*You may also like*: a score. In SQL a true comparison is 1 and a false one is 0, so:
```sql
(b.author = ?) * 3 + (b.sub_category_id = ?) * 2 + (s.category_id = ?) AS score
...
ORDER BY score DESC
```

**8. Two small design choices**
- Books are **hidden, not deleted**, because old orders still point to them.
- `order_items` keeps the **price paid**, so changing a book's price later does not change old orders or the sales report.

---

## Sample Data

31 real books in 4 categories and 9 sub categories, one demo customer with 15 orders, and 3 books low on stock so the dashboard has something to show.
The book covers are simple designs made for this project. They are not the publishers' covers.

## Possible Improvements

- CSRF tokens on forms
- Online payment (for example Razorpay) besides Cash on Delivery
- Order emails to the customer
- Page numbers when there are many books

---

## Project History

This project started during my internship at **Dotch Endeavours Pvt. Ltd**, Mysore (28 April 2025 to 28 July 2025),
where I worked as a **Frontend Developer** on a bookshop built from a free open-source PHP template.

In 2026 I rewrote it from scratch: plain PHP with PDO instead of the template, a new database with foreign keys,
password hashing, transactions for orders and stock, the book suggestions and a new design.
The internship version is kept in the branch [`internship-version`](../../tree/internship-version).

## Author

**Basavaraj Biradar**, Data Analyst & Data Engineer
GitHub: [basavarajbiradar8055](https://github.com/basavarajbiradar8055)
