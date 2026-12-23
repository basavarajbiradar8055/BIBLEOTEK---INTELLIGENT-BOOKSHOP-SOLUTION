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
- `database/` – SQL database file (`bibliotek_db.sql`)
- `setup.php` – One-time database setup
- `assets/` – Website CSS and JavaScript
- `dist/` and `plugins/` – AdminLTE theme and the libraries the pages load (jQuery, Bootstrap, DataTables, etc.)
- `uploads/` – Logo, cover and product images

## Getting Started
1. Install XAMPP, open the **XAMPP Control Panel** and click **Start** for **Apache** and **MySQL**
2. Copy this project to `C:\xampp\htdocs\bibliotek`
3. Open `http://localhost/bibliotek/setup.php` once — it creates the `bibliotek_db` database and loads the sample data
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
