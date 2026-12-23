# Bibliotek – Intelligent Bookshop Solution

## Overview
Bibliotek is a web-based Intelligent Bookshop Solution developed as part of an internship at **Dotch Endeavours Pvt. Ltd**, Mysore. The project provides a complete online bookshop platform with both a customer-facing website and an admin management panel.

## My Contribution
During my internship, I worked as a **Frontend Developer** — designing and building the user interface for both the customer website and the admin panel using HTML, CSS, Bootstrap, and JavaScript.

The project is built on a free open-source PHP "Online Book Shop System" template, which I customised during the internship.

## Features
- Customer registration and login
- Book browsing by category and subcategory
- Book search (title, author, description)
- Shopping cart management
- Checkout with Cash on Delivery or PayPal (sandbox / test mode)
- Admin dashboard with totals for books, pending orders and sales
- Book and inventory management
- Order tracking and status updates
- Sales report by date range
- System settings (shop name, logo, about page)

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
- `inc/` – Header, footer, navigation includes
- `database/` – SQL database file
- `assets/` – Website CSS and JavaScript
- `dist/` and `plugins/` – AdminLTE theme and the libraries the pages load (jQuery, Bootstrap, DataTables, etc.)
- `uploads/` – Logo, cover and product images

## Getting Started
1. Install XAMPP and start Apache and MySQL
2. Copy the project to `C:\xampp\htdocs\book_shop` (the folder must be named `book_shop`, or change `base_url` in `initialize.php`)
3. Open phpMyAdmin and create a database named `book_shop_db`
4. Import `database/book_shop_db.sql`
5. Open `http://localhost/book_shop` in the browser (admin panel: `http://localhost/book_shop/admin`)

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
- Removed unused files left over from the template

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
