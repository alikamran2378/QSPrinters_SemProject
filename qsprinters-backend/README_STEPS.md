# QS Printers Laravel Setup

This repository now keeps customer frontend source files in the project-level `frontend/` folder. Laravel serves them from the same origin as the API and admin panel. Do not use the old instruction below about copying the website into `public/`.

## Local setup
1. Start MySQL in XAMPP and create database `qsprinters`.
2. Open a terminal in `qsprinters-backend`.
3. Copy `.env.example` to `.env` and set DB credentials, `ADMIN_EMAIL`, and a strong `ADMIN_PASSWORD`.
4. Run `composer install` if `vendor/` is missing.
5. Run `php artisan key:generate` on first setup, then `php artisan optimize:clear`.
6. Run `php artisan migrate --seed`.
7. Run `php artisan serve`.
8. Open customer home at `http://127.0.0.1:8000/`.

## URLs
- Customer homepage: `/`
- Products: `/products`
- Custom order: `/custom-order`
- Product API: `/api/products`
- Custom order API: `/api/custom-orders`
- Admin login: `/admin/login`

The `frontend/` folder remains the single source for customer HTML, CSS, JavaScript and images. Laravel's `/customer-assets/...` route serves those files. Same-origin API requests are used, so local CORS setup is not required.
