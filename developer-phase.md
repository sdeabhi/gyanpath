# GyanPath – Developer Phase & Implementation Plan

This document tracks the phased foundation setup for **GyanPath**, a bilingual (English & Hindi) educational and competitive examination preparation platform built on **Laravel 13**.

---

## Phase 1: Inspect Existing Project (Completed)
- **Framework**: Laravel `13.49.0` (`laravel/framework: ^13.0`)
- **PHP**: `8.5.14` (required extensions `pdo_mysql`, `pdo_sqlite`, `mbstring`, `intl`, `openssl`, `gd`, `zip`, `bcmath`, `curl`, `xml` all enabled)
- **Frontend**: Vite `7.0.7`, Tailwind CSS `4.0.0` (`@tailwindcss/vite`), `laravel-vite-plugin` `2.0.0`, Node `v24.14.0`, npm `11.9.0` (`node_modules` not yet installed)
- **Routing**: `bootstrap/app.php` uses Laravel 13 `Application::configure()->withRouting(...)`
- **Database**: Currently configured with SQLite for local default; will support MySQL via `.env` and SQLite in-memory for automated tests (`phpunit.xml`).

---

## Phase 2: Create Professional Folder Structure
- **Backend (`app/`)**:
  - `Console/`, `Enums/` (`ContentStatus.php`, `ContentType.php`), `Exceptions/`
  - `Http/Controllers/Admin/`, `Http/Controllers/Frontend/`
  - `Http/Middleware/`, `Http/Requests/Admin/`, `Http/Requests/Frontend/`, `Http/Resources/`
  - `Models/`, `Policies/`, `Providers/`, `Repositories/`, `Services/Content/`, `Services/Quiz/`, `Support/`
- **Frontend (`resources/views/`)**:
  - `layouts/` (`app.blade.php`, `guest.blade.php`, `admin.blade.php`)
  - `components/` (`header.blade.php`, `footer.blade.php`, `sidebar.blade.php`, `breadcrumbs.blade.php`, `search-box.blade.php`, `language-switcher.blade.php`, plus SEO meta component)
  - `frontend/` (`home.blade.php`, `categories/`, `subjects/`, `chapters/`, `lessons/`, `quizzes/`, `search/`)
  - `admin/` (`dashboard/`, `categories/`, `subjects/`, `chapters/`, `topics/`, `lessons/`, `questions/`, `quizzes/`)
  - `errors/` (`404.blade.php`, `500.blade.php`)
- **Routes (`routes/`)**:
  - `web.php`, `admin.php`, `console.php`
- **Documentation (`docs/`)**:
  - `PROJECT_OVERVIEW.md`, `ARCHITECTURE.md`, `FOLDER_STRUCTURE.md`, `DATABASE_SCHEMA.md`, `ROUTING.md`, `LOCAL_SETUP.md`, `DEVELOPMENT_ROADMAP.md`

---

## Phase 3: Database Design, Migrations, Enums & Models
- **Bilingual Strategy**: Dedicated `_en` and `_hi` columns on translatable entities (`categories`, `subjects`, `chapters`, `topics`, `lessons`, `questions`, `question_options`, `quizzes`, `tags`) for fast server-side rendering, zero extra join overhead, and clean SEO/slug support.
- **Enums**:
  - `App\Enums\ContentStatus` (`draft`, `published`, `archived`)
  - `App\Enums\ContentType` (`lesson`, `article`, `notes`, `practice`, `quiz`)
- **Tables & Models**:
  1. `users` (extend with `role` and `is_active` via non-destructive migration)
  2. `categories`
  3. `subjects`
  4. `chapters`
  5. `topics`
  6. `lessons`
  7. `questions`
  8. `question_options`
  9. `quizzes`
  10. `quiz_questions`
  11. `tags`
  12. `lesson_tag` (pivot)

---

## Phase 4: Routes, Controllers, Middleware & Auth Foundation
- Register `routes/admin.php` in `bootstrap/app.php` with `web` middleware, `/admin` prefix, and `admin.` route name prefix.
- Create `SetLocale` middleware for persistent English/Hindi language switching (`session` + `app()->setLocale()`).
- Create `EnsureUserIsAdmin` middleware and `UserRole` / `isAdmin()` helper on `User`.
- Use Laravel's built-in session authentication (`Auth::attempt`, `auth` middleware, `Gate` / `Policy`) for Admin login & dashboard without unnecessary third-party auth packages.
- Create thin Frontend & Admin controllers and Form Request classes.

---

## Phase 5: Blade Layouts, Components, SEO & Localization
- W3Schools-style responsive 3-column educational layout (header, collapsible left sidebar, main content, right quick-links/placeholder sidebar, footer) using Tailwind CSS v4.
- Reusable SEO partial/component (`<x-seo-meta>`) supporting dynamic title, meta description, canonical URL, Open Graph, and Twitter Card metadata.
- Dynamic `sitemap.xml` route/controller and `public/robots.txt`.
- Localization files in `lang/en/` and `lang/hi/` (`messages.php`, `nav.php`).

---

## Phase 6: Seeders, Config & Testing
- Configure `config/app.php` (`name` => `GyanPath`, `timezone` => `Asia/Kolkata`).
- Create `config/gyanpath.php` for platform defaults (supported locales, initial subjects list, pagination).
- Create `CategorySeeder`, `SubjectSeeder` (with all 15 requested subjects), and update `DatabaseSeeder`.
- Write Feature & Unit tests:
  - Homepage loads successfully
  - Public category & subject routes work
  - Language switching (`en` <-> `hi`) works
  - Admin routes are protected from guests and non-admin users
  - Eloquent model relationships work

---

## Phase 7: Documentation & Final Verification
- Write all 7 documentation files in `docs/`.
- Run `php artisan test`, `php artisan route:list`, and `vendor/bin/pint --test` (or check code style).
- Deliver final summary with exact PowerShell commands.
