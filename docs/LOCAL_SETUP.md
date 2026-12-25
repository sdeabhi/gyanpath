# GyanPath – Local Setup (Windows PowerShell 5.1)

## Prerequisites
- PHP 8.3+ (tested on PHP 8.5.14) with `pdo_mysql`, `pdo_sqlite`, `mbstring`, `intl`, `openssl`, `gd`, `zip`
- Composer
- Node.js & npm
- MySQL 8.x (or SQLite for quick local testing)

## Setup Commands
```powershell
cd D:\Projects\gyanpath

# 1. Install PHP dependencies (if not already installed)
composer install

# 2. Install frontend dependencies and build Tailwind/Vite assets
npm install
npm run build

# 3. Configure .env for MySQL (update DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
# Ensure APP_NAME=GyanPath and APP_TIMEZONE=Asia/Kolkata

# 4. Run database migrations and seed initial categories & 15 subjects
php artisan migrate
php artisan db:seed

# 5. Run automated tests
php artisan test

# 6. Start local development servers
php artisan serve
# In a second PowerShell terminal (for Vite HMR during frontend development):
npm run dev
```
