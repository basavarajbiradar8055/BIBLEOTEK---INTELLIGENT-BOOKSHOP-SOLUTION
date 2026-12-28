# Bibliotek – Intelligent Bookshop Solution

## Overview
Bibliotek is a web-based Intelligent Bookshop Solution developed as part of an internship at **Dotch Endeavours Pvt. Ltd**, Mysore. The project provides a complete online bookshop platform with both a customer-facing website and an admin management panel.

## Screenshots

![Bibliotek home page](Images/home.jpg)

| Book page with suggestions | On a phone |
|---|---|
| ![Book page](Images/book_page.jpg) | ![Phone view](Images/phone.jpg) |

## My Contribution
During my internship, I worked as a **Frontend Developer** — designing and building the user interface for both the customer website and the admin panel using HTML, CSS, Bootstrap, and JavaScript.

The project is built on a free open-source PHP "Online Book Shop System" template, which I customised during the internship.

## Features
- Customer registration and login
- Book browsing by category and subcategory, sorted by newest, price or title
- Book search (title, author, description)
- **Smart suggestions** on every book page (see below)
- **Best sellers** and **new arrivals** on the home page
- Works on phones, tablets and laptops
- Shopping cart management
- Checkout with Cash on Delivery or PayPal (sandbox / test mode)
- Admin dashboard with totals for books, pending orders and sales
- Book and inventory management
- Order tracking and status updates
- Sales report by date range
- System settings (shop name, logo, about page)

## How the Smart Suggestions Work
Every book page shows two lists, each made with one SQL query in `view_product.php`:

**1. Customers who bought this also bought** – books that were in the same orders as this book.
The `order_list` table is joined with itself on `order_id`:
```sql
SELECT p.*, COUNT(*) AS times
FROM order_list a
JOIN order_list b ON b.order_id = a.order_id AND b.product_id != a.product_id
JOIN products p ON p.id = b.product_id
WHERE a.product_id = {this book}
GROUP BY p.id
ORDER BY times DESC
LIMIT 4
```

**2. You may also like** – every other book gets a score:
same author = 3 points, same type (sub category) = 2 points, same category = 1 point.
The 4 books with the highest score are shown.
```sql
(p.author = '{author}') * 3 + (p.sub_category_id = {sub}) * 2 + (p.category_id = {cat}) AS score
```

**Best sellers** on the home page are the books with the most copies sold (`SUM(quantity)` from `order_list`).

## Sample Data
`database/bibliotek.sql` has 31 real books (titles, authors and short descriptions) in 4 categories and 9 sub categories, with prices in rupees and 15 sample orders so the suggestions and best sellers have data to work with.
The book covers in `uploads/product_<id>/cover.jpg` are simple designs made for this project, not the publishers' covers.

## Technologies Used
- **Frontend:** HTML, CSS, JavaScript, Bootstrap, jQuery
- **Admin theme:** AdminLTE
- **Backend:** PHP
- **Database:** MySQL
- **Server:** Apache (XAMPP)
- **Version Control:** Git & GitHub

## Project Structure
- `admin/` – Admin panel pages
- `classes/` – PHP backend classes (login, orders, cart, settings)
- `inc/` – Header, footer, top menu and `book_card.php` (one book card, used on every page)
- `database/` – SQL database file (`bibliotek.sql`)
- `setup.php` – One-time database setup
- `assets/` – Website CSS and JavaScript (`assets/css/bibliotek.css` is the shop design)
- `dist/` and `plugins/` – AdminLTE theme and the libraries the pages load (jQuery, Bootstrap, DataTables, etc.)
- `uploads/` – Logo and book covers (`product_<id>/`)
- `Images/` – Screenshots for this README

## Getting Started
1. Install XAMPP, open the **XAMPP Control Panel** and click **Start** for **Apache** and **MySQL**
2. Copy this project to `C:\xampp\htdocs\bibliotek`
3. Open `http://localhost/bibliotek/setup.php` once — it creates the `bibliotek` database and loads the sample data
4. Open `http://localhost/bibliotek` (admin panel: `http://localhost/bibliotek/admin`)

To work on the code, open the `C:\xampp\htdocs\bibliotek` folder in VS Code (**File → Open Folder**). Changes show up after a browser refresh.
Using a different folder name? Change `base_url` in `initialize.php`.

## Login Details
**Admin (demo account — change the password after installing):**
- Username: `admin`
- Password: `admin123`

## Security Improvements
After the internship I cleaned up the code and fixed common security problems from the template:
- Admin and customer login use **prepared statements**, so SQL injection like `' OR 1=1 --` no longer works
- Values from the web address are escaped before they are used in SQL queries
- Only known pages can be opened through `?p=` / `?page=` (no access to other files)
- Search text is escaped before it is shown on the page (prevents script injection)
- Customers can only view their own orders and update their own account
- Customers get their own login type (2), so a customer account can no longer open the admin panel
- Removed unused files left over from the template

## Updates After the Internship (2026)
- New shop design: home page with search, categories, best sellers and new arrivals; book list with a category menu and sorting; new book page, About page and footer
- Smart suggestions on the book page and best sellers on the home page
- Fixed the layout on phones (an old template style turned off the grid on small screens)
- 31 real books with covers, prices in rupees (₹) instead of pesos, and sample orders
- Shared helpers in `config.php`: `book_cover()` finds a book's cover and `rupees()` formats a price
- Fixed the admin dashboard: Pending Orders now counts orders (it added up order ids), Total Sales adds up all orders that are not cancelled, and Books in Stock subtracts copies sold

## Future Enhancements
- Mobile app support
- Barcode/QR code scanning
- Multi-branch management
- Advanced sales analytics
- Email/SMS notifications
- Prepared statements in the remaining admin queries
- Store passwords with `password_hash()` instead of MD5

## Internship Details
- **Company:** Dotch Endeavours Pvt. Ltd
- **Duration:** 12 weeks (28 April 2025 – 28 July 2025)
- **Certificate ID:** HVLBHS-CE002302
