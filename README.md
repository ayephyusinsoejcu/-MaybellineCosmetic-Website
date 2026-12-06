# Maybelline Cosmetic Store

A PHP + MySQL e-commerce web application for a cosmetics store, with a customer-facing shop and an admin back office for managing products, customers and orders.

## Features

**Customer side**
- Browse products, add to cart, and check out (`home.php`, `shop.php`, `checkout.php`)
- Informational pages: About Us, FAQ, Contact Us

**Admin side** (`index.php`)
- Products: view, insert, search/update, delete
- Customers: view, insert, search/update, delete
- Orders: view, insert, search/update, delete

## Tech Stack

- PHP (PDO for database access)
- MySQL / MariaDB
- HTML, CSS ([W3.CSS](https://www.w3schools.com/w3css/)), Font Awesome

## Project Structure

```
├── css/style.css          # Styles
├── img/                   # Logos and product images
├── database/schema.sql    # MySQL schema
├── DBConnection.php       # PDO connection settings
├── login.php / logout.php
├── index.php              # Admin dashboard
├── home.php, shop.php, checkout.php   # Customer pages
├── *products.php, *customers.php, *orders.php   # CRUD pages
└── aboutus.php, fqa.php, contactus.php
```

## Getting Started

1. Install [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP + MySQL stack).
2. Clone into your web root (e.g. `htdocs`):
   ```bash
   git clone https://github.com/<your-username>/MaybellineCosmetic.git
   ```
3. Start Apache and MySQL, then import the schema:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
   (or import `database/schema.sql` through phpMyAdmin)
4. Check the credentials in `DBConnection.php` (defaults: host `localhost`, user `root`, empty password, database `maybellinenw_db`).
5. Open `http://localhost/MaybellineCosmetic/login.php`.

## Demo Login

| Role     | Username   | Password |
|----------|------------|----------|
| Admin    | `admin`    | `123`    |
| Customer | `customer` | `123`    |

## Known Limitations

This started as a learning/school project and is **not production-ready**:

- Login uses hard-coded credentials and does not enforce sessions on admin pages
- Some SQL queries concatenate user input (SQL injection risk) — migrate to prepared statements
- Passwords are not hashed
- No CSRF protection or input validation

Contributions that improve these are welcome.

## License

[MIT](LICENSE)
