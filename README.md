<p align="center">
  <img src="public/images/bikripos-logo.svg" alt="BikriPOS — Smart Retail & Inventory" width="260" />
</p>

<h1 align="center">BikriPOS — Multi-Tenant SaaS POS &amp; Inventory Platform</h1>

<p align="center">
  A production-ready, multi-branch Cloud Point-of-Sale (POS), Inventory, Customer Due (Baki) Ledger, and SaaS Subscription platform built for Bangladeshi retail shops, super shops, and pharmacies.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13" height="22" />
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3+" height="22" />
  <img src="https://img.shields.io/badge/Vue.js-3-4FC08D?style=flat-square&logo=vuedotjs&logoColor=white" alt="Vue 3" height="22" />
  <img src="https://img.shields.io/badge/Inertia.js-v3-9553E9?style=flat-square" alt="Inertia.js v3" height="22" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4" height="22" />
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL" height="22" />
</p>

<p align="center">
  <strong>Live Demo:</strong> <a href="https://bikripos.hasancode.me/">https://bikripos.hasancode.me/</a>
</p>

---

## Live Demo &amp; Credentials

- **Live Application**: [https://bikripos.hasancode.me/](https://bikripos.hasancode.me/)
- **New Shop Onboarding**: Register any shop at [https://bikripos.hasancode.me/register](https://bikripos.hasancode.me/register) to receive an automatic **7-day free trial**.

| Role                   | Login URL                                                                        | Email                     | Password            |
| ---------------------- | -------------------------------------------------------------------------------- | ------------------------- | ------------------- |
| **Super Admin**        | [https://bikripos.hasancode.me/login](https://bikripos.hasancode.me/login)       | `superadmin@bikripos.com` | `SuperAdmin#2026`   |
| **Shop Owner (Trial)** | [https://bikripos.hasancode.me/register](https://bikripos.hasancode.me/register) | Create your own shop      | Instant 7-day trial |

---

## Overview

**BikriPOS** is a full-stack multi-tenant SaaS application engineered to replace manual paper ledgers and fragmented desktop POS tools for small-to-medium retail businesses across Bangladesh. Each registered shop gets an isolated tenant workspace with multi-branch support, role-based staff permissions, bilingual **English & বাংলা (`EN`/`BN`)** counter UI, and integrated subscription billing with a 7-day free trial.

---

## Key Features & Engineering Highlights

### 1. Multi-Tenant Architecture & Isolation

- **Single-Database, Shared-Schema Isolation**: Enforced across four layers — `BelongsToTenant` Eloquent global scopes, `EnsureTenantActive` middleware, Laravel Policies, and scoped `FormRequest` validation rules.
- **Multi-Branch Operations**: Shop owners can create and switch between branches (`BranchSwitcher`), with branch-level stock, registers, sales, and expenses.
- **Role-Based Access Control (RBAC)**: Supports `owner`, `manager`, `cashier`, `accountant`, and platform `super_admin` roles.

### 2. High-Speed POS Terminal & Thermal Receipts

- **Barcode & SKU Lookup**: Fast cart workflow with item-level and cart-level discounts (`fixed` or `percent`).
- **Atomic Stock & Payment Transactions**: Every sale executes inside `DB::transaction()` with row-level `lockForUpdate()` to prevent race conditions on concurrent checkouts.
- **Local Payment Methods & Split/Due Support**: Supports `Cash`, `bKash`, `Nagad`, `Rocket`, `Card`, and `Bank` alongside partial payments and automatic customer due updates.
- **58mm / 80mm Thermal Receipt & Voiding**: Printable thermal receipts and full sale voiding (`void`) with automatic stock restoration.

### 3. Customer Due (Baki) Ledger, Suppliers & Cash Register

- **Due Management**: Track customer balances, credit limits, and collect partial or full dues with full payment history (`customer_due`).
- **Suppliers & Purchase Orders**: Manage supplier payables, stock-in purchases, and weighted/updated cost prices.
- **Daily Shift Cash Registers**: Open registers with a float and reconcile expected vs. counted cash at closing.

### 4. Analytics, Reports & Dashboards

- **Seller & Super Admin Dashboards**: Interactive SVG bar charts (`Last 7 Days Sales` for branches and `Monthly Subscription Revenue` for platform admin), low-stock alerts, and live KPIs.
- **Financial Reports**: Profit & Loss (P&L), payment method breakdown, top-selling products, and UTF-8 CSV export.

### 5. SaaS Subscriptions, 7-Day Free Trial & Super Admin Panel

- **Trial & Paywall**: New shops select a plan during onboarding, receive an automatic 7-day free trial, and are gated by `EnsureActiveSubscription` once expired until a subscription is activated.
- **Super Admin Management (`/admin`)**: Create/edit plans, inspect tenant shop details, override trials/plans, approve or reject bKash/Nagad/Rocket/Bank subscription requests, publish platform announcements, and view expiring trials & monthly revenue reports.

### 6. Security & Public Marketing Site

- **Authentication**: Login via Email or Bangladeshi phone number (`+8801XXXXXXXXX` normalization), Fortify TOTP 2FA, WebAuthn **Passkeys**, encrypted sessions (`SESSION_ENCRYPT=true`), and `audit_logs` tracking.
- **SEO-Ready Public Landing Page (`/`)**: Bilingual hero with auto-sliding module showcase, dual-direction client logo marquee, interactive POS/Due/Sales preview, dynamic pricing linked to `/register?plan={id}`, Schema.org `SoftwareApplication` JSON-LD, `robots.txt`, and `/sitemap.xml`.

---

## Tech Stack

| Layer                      | Technologies                                                                                  |
| -------------------------- | --------------------------------------------------------------------------------------------- |
| **Backend**                | Laravel 13, PHP 8.3+, Laravel Fortify, Inertia Laravel v3, Laravel Wayfinder                  |
| **Frontend**               | Vue 3 (`<script setup>`), Inertia Vue 3, Tailwind CSS v4, Reka UI, Lucide Icons, Vue Sonner   |
| **Database**               | MySQL / MariaDB (28 migrations across multi-tenancy, POS, inventory, billing, and audit logs) |
| **Code Quality & Testing** | PHPUnit Feature Tests, PHPStan (static analysis), Laravel Pint (PSR-12/Laravel preset)        |

---

## Project Structure Highlights

```text
app/
├── Concerns/BelongsToTenant.php          # Global tenant scoping & auto-assignment
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                        # Super Admin (Plans, Tenants, Subscriptions, Announcements, Reports)
│   │   ├── Auth/                         # Shop onboarding & session auth
│   │   ├── PosController.php             # Atomic POS checkout
│   │   ├── SaleController.php            # Sales history, voiding & thermal receipt
│   │   ├── CustomerController.php        # Customer CRUD & atomic Due collection
│   │   ├── CashRegisterController.php    # Shift open/close & cash reconciliation
│   │   └── DashboardController.php       # KPIs & 7-day sales chart data
│   ├── Middleware/
│   │   ├── EnsureTenantActive.php
│   │   ├── EnsureActiveSubscription.php  # 7-day trial & subscription paywall
│   │   └── EnsureSuperAdmin.php
│   └── Requests/                         # Dedicated FormRequest validation per endpoint
├── Policies/                             # Resource authorization policies
└── Services/                             # StockService, ShopSetupService, PlanLimitService, AuditLogger
```

---

## Local Setup

### Prerequisites

- PHP 8.3+ (with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer
- Node.js 20+ & npm
- MySQL / MariaDB

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/hasankhancode/bikripos.git
cd bikripos

# 2. Install PHP & JS dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate
```

Update `.env` with your MySQL database credentials (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), then run:

```bash
# 4. Run migrations & seed plans / super admin
php artisan migrate --seed
php artisan storage:link

# 5. Build frontend assets
npm run build

# 6. Start the development server
php artisan serve
```

---

## Testing & Code Quality

Automated feature tests run against an isolated MySQL test database configured in `phpunit.xml` (`saas_pos_bd_test`), covering shop onboarding, POS stock/payment/due transactions, multi-tenant isolation, and trial paywall enforcement.

```bash
# Run feature tests
php artisan test

# Run Laravel Pint formatting check
./vendor/bin/pint --parallel

# Run PHPStan static analysis
./vendor/bin/phpstan analyse
```

---

## License

This project is open-sourced under the [MIT License](https://opensource.org/licenses/MIT).
