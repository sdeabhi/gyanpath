# GyanPath – Architecture

## Stack
- **Backend**: Laravel 13 (`^13.0`), PHP 8.3+ (verified on PHP 8.5.14)
- **Frontend**: Server-rendered Blade Templates, Tailwind CSS v4 (`@tailwindcss/vite`), Vite 7
- **Database**: MySQL (production/local) & SQLite in-memory (automated tests)

## Architectural Patterns
1. **Thin Controllers + Services**:
   - Controllers in `app/Http/Controllers/Frontend` and `app/Http/Controllers/Admin` delegate shared queries to services (`NavigationService`, `QuizService`).
2. **Form Request Validation**:
   - Input validation lives in `app/Http/Requests/` (`LoginRequest`, `SearchRequest`).
3. **Bilingual Strategy (`HasBilingualAttributes`)**:
   - Translatable tables store `_en` and `_hi` columns (e.g., `title_en`, `title_hi`).
   - Models use `App\Support\HasBilingualAttributes::localized($field)` so views access `$model->title` or `$model->name` seamlessly with automatic English fallback.
   - Chosen over EAV/translation tables to avoid extra joins on every SSR page load and keep SEO/slug queries fast.
4. **Authentication & Authorization**:
   - Built-in Laravel session authentication (`Auth::attempt`) with `UserRole` enum (`admin`, `editor`, `student`).
   - Protected `/admin` routes via `EnsureUserIsAdmin` middleware (`admin` alias) and `access-admin` Gate.
5. **SEO Architecture**:
   - `App\Support\SeoMeta` value object + `<x-seo-meta>` Blade component.
   - Dynamic `sitemap.xml` via `SitemapController`.
