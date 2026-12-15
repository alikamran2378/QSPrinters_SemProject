# QS Printers – Laravel Backend

This folder contains only the Laravel backend: API endpoints, database migrations and seeders, Eloquent models, admin authentication, order management and protected design-file downloads. The separate customer-facing frontend is in the sibling `../frontend` folder.

## Requirements
- PHP 8.2+ with required Laravel extensions, including PDO MySQL, mbstring, openssl, tokenizer, XML and cURL
- Composer
- XAMPP MySQL

## First-time setup
1. Start MySQL in XAMPP and create a database named `qsprinters` in phpMyAdmin.
2. Copy `.env.example` to `.env`. The example is configured for XAMPP MySQL; update `DB_PASSWORD` if your MySQL root account has a password.
3. Run `composer install` if the `vendor` folder is not present.
4. Set a private `ADMIN_PASSWORD` in `.env`.
5. Run `php artisan key:generate`, `php artisan config:clear`, and `php artisan migrate --seed`.
6. Run `php artisan serve`. The API will be available at `http://127.0.0.1:8000`.
7. Open the sibling `frontend/index.html` with VS Code Live Server. `frontend/config.js` is already configured to use this API address.

## API routes
- `GET /api/products`: returns active products.
- `GET /api/products/{product}`: returns one active product.
- `POST /api/custom-orders`: validates and stores a custom order and optional design file.

## Admin routes
- `/admin/login`: admin login.
- `/admin/orders`: search and manage orders.

Do not share your real `.env` file. It contains your application key and admin password.
