<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="public/images/brand/logo-light.png">
    <img src="public/images/brand/logo.png" alt="Inventory System" width="420">
  </picture>
</p>

# Inventory Management

[![CI](https://github.com/SEngsam/inventory-management/actions/workflows/ci.yml/badge.svg)](https://github.com/SEngsam/inventory-management/actions/workflows/ci.yml)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-3-FB70A9?logo=livewire&logoColor=white)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

An inventory and sales back office built with Laravel and Livewire. It tracks products, purchases, sales, returns and invoices. Every stock change is recorded in an append-only ledger, written inside a database transaction with the affected products locked, so stock stays correct even when two cashiers sell the last unit at the same time.

**Live demo:** _coming soon_ · **Demo login:** see [Demo accounts](#demo-accounts)

![Dashboard](docs/screenshots/dashboard.png)

<!-- Add a short screen recording here, e.g. docs/screenshots/sale-flow.gif -->

## Features

- **Products and catalog**: products with SKU, price, tax, warranty and a low-stock threshold; categories, brands and units with conversions.
- **Purchases**: stock is added only when a purchase is received; editing a purchase applies only the difference.
- **Sales**: pending, completed and cancelled sales. Overselling is rejected with a validation error, and editing or cancelling a sale puts stock back.
- **Returns**: limited to what was sold minus earlier returns, priced from the original sale.
- **Invoices**: numbered invoices with tax, deducting stock through the same ledger, plus PDF export.
- **Stock ledger**: every movement with its type, signed quantity, running balance, source document and user, filterable per product.
- **Low-stock alerts**: an email when a product crosses its threshold, plus a daily digest.
- **Roles and permissions**: route permissions and per-action policies (create, edit, delete), managed from the UI.
- **Dashboard**: sales and returns totals, monthly sales, top sellers, recent activity.
- **English and Arabic**: the full interface in both languages with a right-to-left layout for Arabic, switched per user from the top bar.

| Stock movements | Products |
|---|---|
| ![Stock movements](docs/screenshots/stock-movements.png) | ![Products](docs/screenshots/products.png) |

**Arabic (right-to-left)**

![Dashboard in Arabic](docs/screenshots/dashboard-ar.png)

## Tech stack

| Area | Tools |
|---|---|
| Backend | PHP 8.2+, Laravel 11, Livewire 3 |
| Database | MySQL 8 / MariaDB (SQLite for tests) |
| Auth and permissions | Laravel authentication, spatie/laravel-permission, Laravel policies |
| Frontend | Blade, Bootstrap 5 admin theme, ApexCharts, Vite |
| Documents | barryvdh/laravel-dompdf |
| Quality | Pest, Larastan (level 5), Laravel Pint, GitHub Actions |

## Data model

```mermaid
erDiagram
    CATEGORY ||--o{ PRODUCT : groups
    BRAND |o--o{ PRODUCT : makes
    UNIT |o--o{ PRODUCT : "measured in"
    PRODUCT ||--o{ STOCK_MOVEMENT : "history of"
    USER |o--o{ STOCK_MOVEMENT : records

    SUPPLIER |o--o{ PURCHASE : supplies
    PURCHASE ||--|{ PURCHASE_ITEM : contains
    PRODUCT ||--o{ PURCHASE_ITEM : ""

    CUSTOMER |o--o{ SALE : places
    SALE ||--|{ SALE_ITEM : contains
    PRODUCT ||--o{ SALE_ITEM : ""

    SALE ||--o{ SALE_RETURN : "returned in"
    SALE_RETURN ||--|{ SALE_RETURN_ITEM : contains
    PRODUCT ||--o{ SALE_RETURN_ITEM : ""

    CUSTOMER |o--o{ INVOICE : billed
    USER |o--o{ INVOICE : issues
    INVOICE ||--|{ INVOICE_ITEM : contains
    PRODUCT ||--o{ INVOICE_ITEM : ""

    PRODUCT {
        string sku UK
        string name
        decimal price
        int stock_quantity "cached ledger balance"
        int threshold_stock
    }
    STOCK_MOVEMENT {
        string type "opening, purchase, sale, return, adjustment"
        int quantity "signed: + in, - out"
        int balance_after
        string reference_type "sale, sale_return, purchase, invoice"
        int reference_id
        string note
    }
    PURCHASE {
        string reference_no UK
        date purchase_date
        string status "ordered, pending, received"
    }
    SALE {
        string reference_no
        date sale_date
        string status "pending, completed, cancelled"
    }
    SALE_RETURN {
        string reference_no UK
        date return_date
        decimal total
    }
    INVOICE {
        string invoice_number UK
        string status
        decimal total
        datetime issued_at
    }
```

A stock movement points at its source document through a polymorphic `reference`, so one ledger covers purchases, sales, returns, invoices and manual adjustments. Users, roles and permissions come from spatie/laravel-permission and are left out of the diagram.

## Architecture decisions

### Why a stock ledger instead of a single quantity column

Stock used to be one number that several screens changed directly. When it was wrong, nothing explained why, and edits quietly double-counted: editing a completed sale deducted its stock a second time. Now every change is a row in `stock_movements`.

- **Auditable**: every unit can be traced to a sale, return, purchase, invoice or stock count, and to the user who made it.
- **Append-only**: movements are never updated or deleted; the model refuses both. Corrections are new movements, and undoing a document writes the opposite movement with the same type. A deleted sale shows up as a `+3 sale` movement next to the original `-3`.
- **Fast reads**: `products.stock_quantity` is kept as a cached balance for listing and filtering. Only `StockService` writes it, in the same transaction as the movement. `php artisan stock:reconcile` checks that every product's balance equals the sum of its movements.

### Why transactions and row locks

Two requests can both read "1 in stock" before either one saves, and both sell the same unit. `StockService` closes that gap:

1. Inside a transaction it locks the affected product rows with `SELECT … FOR UPDATE`, so a second request waits until the first commits and then sees the real quantity.
2. It always locks rows in ascending id order, so two transactions touching the same products can't deadlock by taking the locks in opposite orders.
3. It checks every line before writing anything; a sale with one short product saves nothing.

Document services (`SaleService`, `SaleReturnService`, `PurchaseService`, `InvoiceService`) wrap the whole document in that transaction and lock every product they will touch, old and new, before reversing and re-applying an edit. Returns also lock the sale row, so two concurrent returns can't both pass the "not more than sold" check.

This behaviour is tested with two real processes against MySQL ([`tests/Concurrency`](tests/Concurrency)): one holds the lock on the last unit while the other tries to sell it.

### Other choices

- **Policies on every action.** Each Livewire action calls `$this->authorize()` against a policy backed by the same permissions the routes use, and Livewire's action endpoint re-checks the page permission on every request.
- **Low stock as an event.** `StockService` dispatches `StockFellBelowThreshold` only when a product crosses its threshold, after the transaction commits; a queued listener sends the email.
- **Business rules in services, not components.** Livewire components validate input and call services, which hold the stock rules. That keeps the rules testable without the UI.

## Local setup

Requirements: PHP 8.2+, Composer, Node 18+, and MySQL 8 or MariaDB 10.6+.

```bash
git clone https://github.com/SEngsam/inventory-management.git
```

```bash
cd inventory-management
```

```bash
composer install
```

```bash
npm install
```

```bash
cp .env.example .env
```

```bash
php artisan key:generate
```

Create an empty database and set `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env`, then:

```bash
php artisan migrate --seed
```

```bash
npm run build
```

```bash
php artisan serve
```

Open http://localhost:8000. The seeder replays four months of activity, which takes a few seconds.

Low-stock emails are queued. Run a worker to send them, and the scheduler for the daily digest:

```bash
php artisan queue:work
```

```bash
php artisan schedule:work
```

After adding routes or policies, grant the new permissions to the admin role:

```bash
php artisan permissions:sync
```

## Demo accounts

Created by the demo seeder. The password for all of them is `password`.

| Email | Role | Can do |
|---|---|---|
| demo@user.com | admin | everything |
| cashier@user.com | cashier | sales, returns, invoices, customers |
| storekeeper@user.com | storekeeper | products, purchases, suppliers, stock movements |

## Running the tests

The suite uses Pest. By default it runs on in-memory SQLite and doesn't need a database server:

```bash
vendor/bin/pest
```

The concurrency suite needs row locks, so it is skipped on SQLite. Run it against MySQL or MariaDB:

```bash
DB_CONNECTION=mysql DB_DATABASE=inventory_testing DB_USERNAME=root DB_PASSWORD=secret vendor/bin/pest --testsuite=Concurrency
```

Static analysis and code style:

```bash
vendor/bin/phpstan analyse
```

```bash
vendor/bin/pint --test
```

GitHub Actions runs all of these on every pull request: Pint and Larastan, the Pest suite on SQLite, and the concurrency suite on MySQL 8.

## License

Released under the [MIT License](LICENSE).
