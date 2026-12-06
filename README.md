# PennyWise - Personal Finance Tracker

PennyWise is a web application for tracking income and expenses, planning monthly budgets and reviewing spending habits through reports and dashboards. It is a manually maintained educational tracker: it does **not** connect to bank accounts or move money.

Built with Laravel 13 and MariaDB (XAMPP), using **no JavaScript at all**. Every feature works through normal server requests and page reloads.

## Objectives

- Practise Laravel MVC, Eloquent, validation, policies and testing.
- Build a secure multi-user application where each person sees only their own data.
- Deliver a polished, responsive interface using only HTML, CSS and Blade.

## Features

- **Accounts:** registration, login, logout, remember me, rate-limited login, forgot and reset password, profile editing, password change
- **Dashboard:** income, expense, net cash flow and monthly savings; 6-month income vs expense bars; spending by category; budget progress; recent transactions
- **Transactions:** add, edit and delete income or expenses with search, filters, sorting and pagination; delete asks for confirmation on a separate page
- **Categories:** default income and expense categories per user, custom categories, rename, safe deletion
- **Budgets:** monthly budget per expense category, progress bars, over-budget warnings
- **Reports:** filter by period, type and category; highest and lowest spending category
- **CSV export** of transactions and reports, with CSV formula-injection protection
- Indian Rupee formatting (INR)

## Technologies

| Layer | Technology |
|---|---|
| Language | PHP 8.3+ |
| Framework | Laravel 13 (MVC) |
| Database | MariaDB (bundled with XAMPP) |
| ORM | Eloquent |
| Templates | Blade |
| Styling | Custom CSS3 with CSS variables |
| Tests | PHPUnit |
| Tools | VS Code, Composer, XAMPP, Git |


## Screenshots

![Home](docs/screenshots/home.png)
![Register](docs/screenshots/register.png)
![Dashboard](docs/screenshots/dashboard.png)
![Transactions](docs/screenshots/transactions.png)
![Budgets](docs/screenshots/budgets.png)
![Reports](docs/screenshots/reports.png)
![Settings](docs/screenshots/settings.png)
![Mobile dashboard](docs/screenshots/mobile-dashboard.png)

## Installation (Windows, XAMPP)

1. Install XAMPP and Composer. Make sure PHP 8.3 or newer is available, and enable the `intl` extension in `C:\xampp\php\php.ini` (remove the `;` before `extension=intl`).
2. Start the **MySQL** module in the XAMPP Control Panel. (It is MariaDB, despite the label.)
3. Open phpMyAdmin at `http://localhost/phpmyadmin` and create a database named `pennywise` with collation `utf8mb4_unicode_ci`.
4. Clone the project and install dependencies:
   ```powershell
   git clone https://github.com/YOUR-USERNAME/personal-finance-tracker-laravel.git
   cd personal-finance-tracker-laravel
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
5. Check `.env`: the defaults use `DB_CONNECTION=mariadb`, host `127.0.0.1`, port `3306`, database `pennywise`, user `root` and an empty password. Change them if your XAMPP differs.
6. Create the tables:
   ```powershell
   php artisan migrate
   ```
7. Run the app:
   ```powershell
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` and register an account. Default categories are created automatically.

Password reset emails are written to `storage/logs/laravel.log` (`MAIL_MAILER=log`), so no mail server is needed.

## Database structure

```mermaid
erDiagram
    USERS ||--o{ CATEGORIES : owns
    USERS ||--o{ TRANSACTIONS : records
    USERS ||--o{ BUDGETS : plans
    CATEGORIES ||--o{ TRANSACTIONS : classifies
    CATEGORIES ||--o{ BUDGETS : limits

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string currency
    }
    CATEGORIES {
        bigint id PK
        bigint user_id FK
        string name
        string type
    }
    TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string type
        decimal amount
        date transaction_date
        string payment_method
        string description
    }
    BUDGETS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        date budget_month
        decimal amount
    }
```

- Money is stored as `DECIMAL(12,2)`, never floating point.
- Unique keys: category name per user and type; one budget per user, category and month.
- A category in use cannot be deleted (foreign key `RESTRICT` plus an application check).
- Totals are always calculated from transactions, never stored.

## Project structure

| Path | Purpose |
|---|---|
| `app/Models` | User, Category, FinanceTransaction, Budget |
| `app/Http/Controllers` | Auth, Dashboard, Transaction, Category, Budget, Report, Profile |
| `app/Http/Requests` | Form Request validation classes |
| `app/Policies` | Ownership rules for transactions, categories and budgets |
| `app/Services` | `BudgetSummary` and `CsvExporter` |
| `database/migrations` | Table definitions |
| `resources/views` | Blade layouts, components and pages |
| `public/css/pennywise.css` | The single stylesheet |
| `tests/Feature` | Automated tests |

## Security features

- Passwords hashed; login rate limiting; sessions regenerated on login and invalidated on logout
- CSRF token on every form; Blade escapes all output
- Every query is scoped to the logged-in user, and policies return 403 for other users' records
- Category and budget ownership and type are validated on the server
- Reset links are single-use and the reset form never reveals which emails exist
- CSV export neutralises cells starting with `=`, `+`, `-` or `@`
- Set `APP_DEBUG=false` and use a database password before any public deployment

## Testing

```powershell
php artisan test
```
The suite (39 tests) uses an in-memory SQLite database, so it never touches your real data. It covers authentication, transactions, categories, budgets, ownership, CSV export, profile and password reset. The dashboard's 6-month chart uses a MariaDB function and is verified manually.

## Future improvements

- Multi-currency support
- Recurring transactions
- Email verification
- Opening balances and account management

## Author

KALSARIYA NIKUNJ NARENDRABHAI