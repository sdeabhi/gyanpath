# GyanPath – Folder Structure

## Backend (`app/`)
- `Console/` – Artisan commands
- `Enums/` – PHP 8.1+ backed enums (`ContentStatus`, `ContentType`, `UserRole`)
- `Exceptions/` – Custom exception classes
- `Http/Controllers/Admin/` – Admin authentication and dashboard controllers
- `Http/Controllers/Frontend/` – Public website controllers (home, categories, subjects, chapters, lessons, quizzes, search, locale, sitemap)
- `Http/Middleware/` – `SetLocale`, `EnsureUserIsAdmin`
- `Http/Requests/Admin/` & `Http/Requests/Frontend/` – Form Request validation classes
- `Http/Resources/` – Reserved for future API/JSON resources
- `Models/` – Eloquent models (`User`, `Category`, `Subject`, `Chapter`, `Topic`, `Lesson`, `Question`, `QuestionOption`, `Quiz`, `QuizQuestion`, `Tag`)
- `Policies/` – Authorization policies
- `Providers/` – `AppServiceProvider` (Gate & Blade layout component registration)
- `Repositories/` – Reserved for query repositories if needed
- `Services/Content/` & `Services/Quiz/` – Domain services (`NavigationService`, `QuizService`)
- `Support/` – Shared helpers (`HasBilingualAttributes`, `SeoMeta`)

## Frontend (`resources/`)
- `css/app.css` – Tailwind CSS v4 entry
- `js/app.js` – Minimal vanilla JS (mobile sidebar toggle)
- `views/layouts/` – `app.blade.php`, `guest.blade.php`, `admin.blade.php`
- `views/components/` – `header`, `footer`, `sidebar`, `breadcrumbs`, `search-box`, `language-switcher`, `seo-meta`
- `views/frontend/` – Public views (`home`, `categories`, `subjects`, `chapters`, `lessons`, `quizzes`, `search`, `sitemap`)
- `views/admin/` – Admin login and dashboard views
- `views/errors/` – `404.blade.php`, `500.blade.php`

## Routes & Localization
- `routes/web.php` – Public website routes
- `routes/admin.php` – Admin routes (`/admin`, `admin.` name prefix)
- `routes/console.php` – Console routes
- `lang/en/` & `lang/hi/` – English and Hindi UI translation files
