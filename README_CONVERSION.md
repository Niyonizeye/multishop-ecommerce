# Legacy PHP → Laravel conversion starter

I inspected your uploaded project and converted its core structure into a Laravel 13 starter app.

## What was mapped

### Legacy pages → Laravel routes/controllers
- `index.php` → `HomeController@index`
- `products.php` → `ProductController@index`
- `product.php` → `ProductController@show`
- `login.php` / `register.php` / `logout.php` → `AuthController`
- `customer/cart.php` + `customer/add-to-cart.php` → `Customer\\CartController`
- `customer/checkout.php` → `Customer\\CheckoutController`
- `customer/dashboard.php` → `Customer\\DashboardController`
- `seller/dashboard.php` → `Seller\\DashboardController`
- `seller/add-product.php` + `seller/products.php` → `Seller\\ProductController`
- `admin/dashboard.php` → `Admin\\DashboardController`

## Included in this conversion
- Laravel project scaffold
- Role middleware (`admin`, `seller`, `customer`)
- Models and relationships for the ecommerce schema
- Migrations covering `database.sql`, `commission_migration.sql`, and `payment_migration.sql`
- Basic Blade views for public, customer, seller, and admin areas
- Seed data for admin account and categories
- Copied CSS/no-image assets from the legacy project

## Not fully migrated yet
These legacy files still need manual/next-pass conversion into full Laravel features:
- `admin/categories.php`
- `admin/customers.php`
- `admin/orders.php`
- `admin/payments.php`
- `admin/reports.php`
- `admin/sellers.php`
- `seller/edit-product.php`
- `seller/orders.php`
- `seller/commissions.php`
- `seller/profile.php`
- `customer/orders.php`
- `customer/payment/receipt.php`
- `profile.php`

## Setup
1. `cp .env.example .env`
2. Configure MySQL in `.env`
3. `composer install`
4. `php artisan key:generate`
5. `php artisan migrate --seed`
6. `php artisan serve`

## Demo admin
- Email: `admin@shop.com`
- Password: `password`

## Recommended next steps
1. Import old data with a one-off Artisan command or SQL import mapper.
2. Convert remaining admin/seller/customer pages into controllers + Blade views.
3. Move uploads to Laravel storage and use `storage:link`.
4. Replace custom auth with Breeze/Jetstream if you want password reset and email verification.
