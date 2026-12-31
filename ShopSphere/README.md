# ShopSphere — PHP & MySQL E-commerce Project

ShopSphere is a general-purpose e-commerce demonstration application built with PHP 8+, PDO, MySQL/MariaDB, HTML, CSS and JavaScript. It uses a simple OOP/MVC-style structure.

## Included features
- Customer registration, login and logout
- Password hashing and session regeneration
- Product catalogue and search
- Session-based shopping cart with quantity updates
- Checkout with Cash on Delivery
- Order history for customers
- Admin dashboard, product create/edit/delete and order-status management
- Stock validation and transactional order creation
- PDO prepared statements, CSRF tokens and output escaping
- SQL schema and sample catalogue data

## Requirements
- XAMPP with PHP 8+ and MySQL/MariaDB
- Composer
- Apache rewrite module enabled

## Installation (XAMPP)
1. Extract the `ShopSphere` folder into `C:\\xampp\\htdocs\\`.
2. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
3. Import `database/shopsphere_db.sql`.
4. Check `config/database.php`. The included default uses XAMPP MySQL on port `3306`, database `shopsphere_db`, username `root`, and a blank password. If your XAMPP MySQL uses a different port, change only the `port` value here to that XAMPP port. This does not configure or modify any other MySQL installation.
5. Open a terminal in `C:\\xampp\\htdocs\\ShopSphere` and run `composer install`.
6. Open `http://localhost/ShopSphere/`.

If Composer is unavailable, install it and run `composer install` to generate `vendor/autoload.php`.

## Create an administrator
1. Register a normal account through the website.
2. In phpMyAdmin, select `shopsphere_db` and open the SQL tab.
3. Run the following query, replacing the email:
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`
4. Log out and log back in. The Admin link will appear.

## Notes
- This project currently supports Cash on Delivery. A real online payment gateway such as Razorpay requires merchant credentials, server-side order creation, signature verification, webhook verification and testing; do not treat a client-side payment success message as proof of payment.
- Product images can be added by entering a valid image URL in the admin product form. For production, upload handling should validate file type, size and storage location.
- Before public deployment, configure HTTPS, secure cookie settings, mail delivery, backups, rate limiting, audit logging and production credentials. Do not use the default XAMPP root account in production.
- This is a complete runnable academic/demo foundation, not a production-certified commerce service.
