# MERA E-Commerce Website

MERA is a simple PHP and MySQL e-commerce website for selling perfumes and slider shoes online. The design uses the MERA white and gold brand style.

## Main Features

- Home page
- Product catalog with search and category filters
- Product details page
- Shopping cart
- Login and registration
- Customer account page
- Order placement
- About and contact pages
- Admin dashboard for products, orders, and customers

## Setup

1. Create a MySQL database named `mera_store`.
2. Import `database/mera_store.sql`.
3. Update `config/database.php` with your MySQL username and password.
4. Run the site with PHP:

```bash
php -S localhost:8000
```

5. Open `http://localhost:8000`.

Default admin login:

- Email: `admin@mera.test`
- Password: `password`
