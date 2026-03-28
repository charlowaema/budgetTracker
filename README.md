# 💸 FlowFunds — Budget Tracker (Laravel)

A world-class personal finance tracker built with Laravel. Features a stunning dark/light UI,
real-time charts, budget tracking, savings goals, and full CSV export.

---

## ✅ Features

- 📊 **Dashboard** — Monthly stats, donut chart, bar chart, recent transactions, budget status
- 💳 **Transactions** — Full CRUD with search, filter by type/category/month/year, pagination
- 🎯 **Budgets** — Monthly budgets per category with live progress bars & overspend alerts
- 📈 **Reports** — Yearly line chart, category breakdown, top expenses, CSV export
- 🏆 **Savings Goals** — Track goals with progress, add contributions, color-coded
- 🏷️ **Categories** — Custom income/expense categories with colors
- 🌙 **Dark/Light Mode** — Persistent toggle
- 🔐 **Authentication** — Laravel Breeze (login/register/demo account)

---

## 🚀 Setup Instructions

### 1. Create Laravel Project

```bash
composer create-project laravel/laravel budget-tracker
cd budget-tracker
```

### 2. Install Laravel Breeze (Authentication)

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
```

### 3. Copy All Project Files

Copy all the generated files into your project, maintaining the same directory structure:

```
app/
  Http/Controllers/
    DashboardController.php
    TransactionController.php
    BudgetController.php
    ReportController.php
    SavingsGoalController.php
    CategoryController.php
  Models/
    User.php
    Category.php
    Transaction.php
    Budget.php
    SavingsGoal.php
  Policies/
    TransactionPolicy.php

database/
  migrations/
    2024_01_01_000001_create_categories_table.php
    2024_01_01_000002_create_transactions_table.php
    2024_01_01_000003_create_budgets_table.php
    2024_01_01_000004_create_savings_goals_table.php
  seeders/
    DatabaseSeeder.php

resources/views/
  layouts/
    app.blade.php
    auth.blade.php
  dashboard/index.blade.php
  transactions/{index,create,edit}.blade.php
  budgets/index.blade.php
  reports/index.blade.php
  goals/index.blade.php
  categories/index.blade.php
  auth/{login,register}.blade.php

routes/web.php
```

### 4. Configure Database

Edit your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=budget_tracker
DB_USERNAME=root
DB_PASSWORD=your_password

APP_NAME=FlowFunds
APP_URL=http://localhost:8000
```

Create the database:
```sql
CREATE DATABASE budget_tracker;
```

### 5. Run Migrations & Seed

```bash
php artisan migrate
php artisan db:seed
```

This creates:
- Default expense categories: Food & Dining, Housing, Transport, Entertainment, Healthcare, Shopping, Education, Utilities
- Default income categories: Salary, Freelance, Business, Investments, Other Income
- Demo account: `demo@budgettracker.com` / `password`

### 6. Register the Transaction Policy

Add to `app/Providers/AuthServiceProvider.php` (or use Laravel 11's `bootstrap/app.php`):

```php
// For Laravel 10 — in AuthServiceProvider.php
use App\Models\Transaction;
use App\Policies\TransactionPolicy;

protected $policies = [
    Transaction::class => TransactionPolicy::class,
];
```

For **Laravel 11**, add to `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    //
})
```
And in `AppServiceProvider::boot()`:
```php
Gate::policy(Transaction::class, TransactionPolicy::class);
```

### 7. Install Frontend Assets

```bash
npm install
npm run dev
```

### 8. Serve the App

```bash
php artisan serve
```

Open: **http://localhost:8000**

---

## 🎨 Design System

| Token | Value | Usage |
|-------|-------|-------|
| `--accent` | `#4f6ef7` | Primary actions, active nav |
| `--green` | `#10b981` | Income, positive values |
| `--red` | `#ef4444` | Expenses, negative values |
| `--amber` | `#f59e0b` | Warnings, savings rate |
| Font Display | Syne | Headers, numbers |
| Font Body | DM Sans | Body text, labels |

---

## 📁 Database Schema

```
users           — id, name, email, password
categories      — id, user_id, name, type (income|expense), icon, color
transactions    — id, user_id, category_id, amount, type, description, date, note
budgets         — id, user_id, category_id, amount, period, month, year
savings_goals   — id, user_id, name, icon, color, target_amount, current_amount, deadline, completed
```

---

## ⭐ Bonus Features Implemented

- [x] Search functionality on transactions
- [x] Pagination (15 per page)
- [x] User authentication (Breeze)
- [x] Top spending category on dashboard
- [x] Highest expense transactions in reports
- [x] Export report to CSV
- [x] Dark/light mode
- [x] Budget overspend alerts (red/amber/green)
- [x] Savings goal contributions
- [x] 6-month income vs expense bar chart
- [x] Yearly line chart in reports
