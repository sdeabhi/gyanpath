# GyanPath — Developer & AI Agent Guide

**Project:** GyanPath  
**Location:** `D:\Projects\gyanpath`  
**Stack:** Laravel 13 (`^13.0`) · PHP 8.5 · Blade Templates · Tailwind CSS v4 (`@tailwindcss/vite`) · Vite 7 · MySQL  
**Rendering:** Server-Side Rendering (SSR)  
**Languages:** English (`en`, default) and Hindi (`hi`)  
**Deployment Target:** Hostinger Premium Web Hosting  

> **Mandatory Rule:** Every human developer and AI agent (including Antigravity) working on GyanPath must read and follow this document before creating or modifying any code, template, migration, or configuration.

---

## 1. Project Development Philosophy

GyanPath is a bilingual educational and competitive examination preparation platform for Indian students and government job aspirants (SSC, Railway, Banking, Police, UPSSSC, BPSC, and State PSC).

Every technical decision must prioritize:
1. **Performance** — fast page loads on budget Android devices and low-bandwidth networks.
2. **SEO & Organic Search Visibility** — clean URLs, server-rendered HTML, and structured metadata.
3. **Modular & Maintainable Architecture** — clear separation of responsibilities and zero overengineering.
4. **Component-Based DRY UI** — reusable Blade components with props and slots; no duplicated markup.
5. **Server-Side Rendering (SSR)** — all public content rendered on the server via Blade.
6. **Mobile-First Responsive Design** — 3-column desktop docs layout collapsing cleanly to a single-column mobile flow.
7. **Accessibility** — semantic HTML, keyboard navigation, high contrast, and `>= 44px` mobile touch targets.
8. **Security** — defense-in-depth using Laravel's built-in protections.
9. **Low Resource Consumption** — shared-hosting-friendly queries, minimal assets, no heavy SPA runtime.
10. **Simple User Experience** — distraction-free reading without decorative clutter.
11. **AdSense Policy Compliance & Readiness** — clean, non-deceptive placeholder slots and required trust pages.
12. **Long-Term Maintainability** — PSR-12, predictable conventions, and automated tests.

---

## 2. Mandatory Technology Rules

### 2.1 Backend
- **Framework & Language:** Laravel 13, PHP 8.3+ (verified on PHP 8.5.14).
- **Database:** MySQL in production/local development; SQLite `:memory:` for fast automated tests (`phpunit.xml`).
- **Core Patterns:** Eloquent ORM, Form Requests (`app/Http/Requests/`), Policies (`app/Policies/`), Middleware (`app/Http/Middleware/`), Backed Enums (`app/Enums/`), and Laravel Cache.
- **Queues:** Use database queues only where genuinely needed; keep standard web requests synchronous and fast.

### 2.2 Frontend
- **Templates:** Server-rendered Laravel Blade (`resources/views/`).
- **Styling:** Tailwind CSS v4 (`resources/css/app.css` via `@tailwindcss/vite`) **exclusively**.
- **Bundler:** Vite 7 (`vite.config.js`).
- **JavaScript:** Minimal vanilla JavaScript (`resources/js/app.js`) using progressive enhancement.

### 2.3 Strict CSS Rules
- **Never** create separate handwritten CSS files for application styling.
- **Never** use Bootstrap, Bulma, Foundation, or any other CSS framework.
- **Never** use inline `style="..."` attributes in Blade templates.
- **Avoid** arbitrary Tailwind values (`w-[...]`, `bg-[#...]`) when a design token exists in `resources/css/app.css` `@theme`.
- **Do not** duplicate long utility class strings across multiple Blade files — extract a reusable Blade component instead.
- If a styling requirement cannot be expressed cleanly with Tailwind utilities, document the limitation and use the smallest maintainable token/utility in `resources/css/app.css`.

### 2.4 JavaScript Rules
- **Do not** introduce React, Vue, Angular, Svelte, Next.js, or jQuery.
- **Do not** add heavy frontend npm packages without explicit justification.
- Core educational content (navigation, lessons, chapters, search, quizzes) must remain readable and navigable even if JavaScript fails or is disabled.

---

## 3. Modular Architecture

Organize code by responsibility under `app/`:

| Directory | Responsibility |
|---|---|
| `app/Enums/` | Backed enums (`ContentStatus`, `ContentType`, `UserRole`) |
| `app/Http/Controllers/Frontend/` | Thin public SSR controllers (`HomeController`, `CategoryController`, `SubjectController`, `ChapterController`, `LessonController`, `QuizController`, `SearchController`, `SitemapController`, `LocaleController`) |
| `app/Http/Controllers/Admin/` | Protected admin controllers (`AuthController`, `DashboardController`, future CRUD controllers) |
| `app/Http/Middleware/` | `SetLocale`, `EnsureUserIsAdmin` |
| `app/Http/Requests/` | Form Request validation (`Admin/LoginRequest`, `Frontend/SearchRequest`) |
| `app/Models/` | Eloquent models, casts, scopes, and relationships |
| `app/Policies/` | Model-level authorization policies |
| `app/Services/` | Meaningful domain logic (`Content/NavigationService`, `Quiz/QuizService`) |
| `app/Support/` | Shared traits & value objects (`HasBilingualAttributes`, `SeoMeta`) |
| `app/Console/Commands/` | Artisan commands (`CreateAdminCommand`) |

### Architectural Guidelines
- **Keep controllers thin:** Validate via Form Requests, fetch via Eloquent/Services, return a View or Redirect.
- **Do not over-abstract:** Avoid unnecessary repository layers when Eloquent scopes and small Services are clearer.
- **Separate Frontend & Admin:** Keep routes (`routes/web.php` vs. `routes/admin.php`), controllers, requests, and views strictly separated.
- **Avoid circular dependencies** and duplicated query logic across controllers.

---

## 4. Component-Based Frontend Architecture (DRY)

All repeated UI elements **must** be implemented as reusable Blade components in `resources/views/components/`.

### Existing & Required Components
- **Layout & Shell:** `layouts/app.blade.php` (supports `:show-sidebar="true|false"`), `layouts/guest.blade.php`, `layouts/admin.blade.php`
- **Global Navigation:** `header.blade.php`, `footer.blade.php`, `sidebar.blade.php` (desktop + mobile slide-in drawer), `sidebar-tree.blade.php`, `breadcrumbs.blade.php`, `search-box.blade.php`, `language-switcher.blade.php`
- **UI Primitives (`components/ui/`):** `button.blade.php` (`primary`, `secondary`, `compact`), `section-header.blade.php`
- **Cards (`components/cards/`):** `subject-card.blade.php`, `exam-card.blade.php`, `practice-card.blade.php`, `feature-card.blade.php`
- **Subject & Lesson Blocks:** `subject/stat-card.blade.php`, `subject/chapter-card.blade.php`, `lesson/callout.blade.php`, `lesson/quick-mcq.blade.php`, `lesson/pagination.blade.php`
- **SEO & Placeholders:** `seo-meta.blade.php`, `ad-slot.blade.php`
- **Future Modules (must follow same pattern):** `quiz-card.blade.php`, `alert.blade.php`, `empty-state.blade.php`, `pagination.blade.php`

### Component Rules
- Use `@props([...])` with sensible defaults and `{{ $attributes->merge([...]) }}`.
- Keep presentation components free of database queries or business logic.
- Share a single tree component (`sidebar-tree.blade.php`) between desktop and mobile drawers — never duplicate navigation markup.
- Public content pages use the 3-column documentation layout (`260px` left sidebar · `max-w-prose` reading column · `240px` right sidebar), collapsing to a single-column flow with a slide-in drawer on mobile.

---

## 5. Design System and UX

All design tokens are centralized in `resources/css/app.css` under `@theme` and `:root` / `.dark`:

- **Colors:**
  - Primary: `#006D44` (light) / `#36C182` (dark)
  - Brand Green: `#04AA6D` · Brand Navy: `#0F172A`
  - Light Surfaces: `#F8FAFC` (background), `#FFFFFF` (surface), `#F1F5F9` (surface-container), `#E2E8F0` (outline-variant)
  - Dark Surfaces: `#0B1120` (background), `#0F172A` (surface), `#1E293B` (surface-container), `#334155` (outline-variant)
  - Semantic Status: Success `#16A34A` / `#DCFCE7`, Warning `#F59E0B` / `#FEF3C7`, Error `#DC2626` / `#FEE2E2`
- **Typography:**
  - Sans/Bilingual: `'Inter', 'Noto Sans Devanagari', sans-serif`
  - Monospace (codes/abbreviations): `'Spline Sans Mono', monospace`
- **Spacing & Radii:**
  - `4px`/`8px` spacing scale (`gutter-xs` 4px, `gutter-sm` 8px, `gutter-md` 16px, `gutter-lg` 24px, `gutter-xl` 32px, `section` 48px)
  - Radii: `sm` (`6px`), `md` (`8px`), `lg` (`10px`), `full` (`9999px` for badges/pills only)
- **Elevation & Motion:**
  - Flat, `1px` hairline borders (`border-outline-variant`) instead of heavy drop shadows or gradients.
  - Crisp `150ms ease-out` state transitions; zero layout-shifting animations.

---

## 6. Server-Side Rendering and SEO

All public pages must return complete, indexable HTML from Blade templates.

### Required SEO Elements (`App\Support\SeoMeta` + `<x-seo-meta>`)
- Unique `<title>` and `<meta name="description">`
- `<link rel="canonical" href="...">`
- Open Graph (`og:title`, `og:description`, `og:type`, `og:url`, `og:site_name`, `og:locale`) and Twitter Card tags
- Robots directives (`index, follow` for content; `noindex, follow` for search; `noindex, nofollow` for admin)
- Semantic heading hierarchy (one `<h1>` per page, ordered `<h2>`–`<h3>`)
- Breadcrumb navigation (`<x-breadcrumbs>`) and internal linking between related lessons and quizzes
- Dynamic XML Sitemap (`/sitemap.xml` via `SitemapController`) and `public/robots.txt`
- Clean, slug-based URLs (`/subjects/{subject:slug}`, `/subjects/{subject:slug}/{chapter:slug}`, `/lessons/{lesson:slug}`, `/quizzes/{quiz:slug}`)

Only add JSON-LD structured data when it accurately reflects visible page content.

---

## 7. Bilingual Architecture (English & Hindi)

- **Default Locale:** `en` (English); **Secondary Locale:** `hi` (Hindi).
- **UI Strings:** Stored in `lang/en/` and `lang/hi/` (`nav.php`, `messages.php`). Never hardcode UI labels in controllers or Blade views when a translation key belongs in `lang/`.
- **Locale Switching:** Handled by `LocaleController` (`/locale/{locale}`) and `SetLocale` middleware, persisted in `session('locale')` (and `users.preferred_locale` when authenticated).
- **Database Content:** Stored in explicit `_en` and `_hi` columns (`name_en`/`name_hi`, `title_en`/`title_hi`, `content_en`/`content_hi`, etc.) and resolved via `App\Support\HasBilingualAttributes::localized($field)` with automatic English fallback.
- **No Auto-Translation:** Educational content must be authored and reviewed in both languages separately.

---

## 8. Performance Engineering

### Core Web Vitals Targets (Goals, Not Guarantees)
- **LCP:** `<= 2.5s` · **INP:** `<= 200ms` · **CLS:** `<= 0.1`

### Backend & Frontend Practices
- Always eager-load relationships (`with(...)`) and use `withCount(...)` to prevent N+1 queries.
- Index foreign keys, `slug`, `status`, and `sort_order` columns.
- Paginate list endpoints (`config('gyanpath.pagination')`).
- Cache stable navigation/sitemap queries in production when traffic grows; measure before optimizing.
- Keep HTML lightweight, avoid unnecessary DOM manipulation, lazy-load below-the-fold images with explicit width/height attributes, and minimize render-blocking scripts.

---

## 9. Google AdSense Readiness

- Use `<x-ad-slot>` for all future advertisement containers so placements can be toggled or disabled centrally.
- **Never** integrate real ad scripts unless explicitly requested.
- Keep ad containers visually distinct from navigation, lesson content, and MCQ buttons, with reserved minimum heights to prevent CLS.
- Before applying for AdSense, ensure these trust and policy pages exist and are linked in the footer:
  - About Us, Contact Us, Privacy Policy, Terms & Conditions, Disclaimer, Editorial Policy.

---

## 10. Security Standards

- Rely on Laravel's built-in CSRF protection (`@csrf`), Blade `{{ }}` output escaping, Eloquent parameterized queries, and `#[Hidden]` / `$fillable` mass-assignment protection.
- **Never** render untrusted user HTML with `{!! !!}`.
- Validate all inputs with Form Requests and enforce authorization via `EnsureUserIsAdmin`, `auth` middleware, and `Policies` / `Gates`.
- Rate-limit authentication and sensitive endpoints.
- **Never** commit `.env`, hardcode passwords/API keys in source code, or expose stack traces (`APP_DEBUG=false` in production).
- Use `php artisan gyanpath:create-admin` to create or update admin accounts securely.

---

## 11. Database and Data Management

- Use sequential, non-destructive migrations (`database/migrations/`). **Never** run `migrate:fresh` or `migrate:reset` against shared/production data.
- Always enforce foreign keys, appropriate `onDelete` behavior, unique slug constraints, and composite indexes.
- Enforce `ContentStatus` (`draft`, `published`, `archived`) via `scopePublished()` on all public queries so unpublished content never leaks.
- Keep relational data normalized; avoid unstructured JSON for relational entities.

---

## 12. Accessibility

- Use semantic HTML5 landmarks (`<header>`, `<nav>`, `<main>`, `<aside>`, `<article>`, `<footer>`).
- Maintain visible focus states, sufficient color contrast (`#006D44` / `#1E293B` on `#FFFFFF`), descriptive link text, and `aria-label` on icon-only buttons.
- Keep mobile interactive targets at least `44px` tall/wide (`min-h-[44px]`).

---

## 13. Search and Content Discovery

- Search covers published subjects, chapters, topics, and lessons across both `_en` and `_hi` fields via `SearchController` and `SearchRequest`.
- Validate query length, paginate results, and keep `/search` marked `noindex, follow`.
- Do not introduce external search engines (Elasticsearch/Algolia) unless database scale genuinely requires it.

---

## 14. Hosting and Deployment Standards (Hostinger Premium)

- Set the web server document root to `public/` — **never** expose `.env`, `vendor/`, `storage/`, or `app/` publicly.
- Build production assets locally (`npm run build`) or in CI if Node.js is unavailable on shared hosting, and deploy `public/build/`.
- Verify PHP version (`8.3+`), required extensions (`pdo_mysql`, `mbstring`, `intl`, `openssl`, `gd`, `zip`), and `storage:link` availability before deploying.
- In production, set `APP_ENV=production`, `APP_DEBUG=false`, HTTPS `APP_URL`, and run `php artisan optimize` (config, route, view caching).
- Maintain regular MySQL database and `.env` backups.

---

## 15. Coding Standards

- Follow **PSR-12** (`vendor/bin/pint` is installed for formatting checks).
- Use Laravel naming conventions: singular models (`Lesson`), plural tables (`lessons`), descriptive controller/service methods, and named routes.
- Centralize shared configuration in `config/gyanpath.php`, statuses/types in `app/Enums/`, and UI text in `lang/`.
- Keep methods small, single-purpose, and free of dead code or unexplained magic values.

---

## 16. Testing and Quality Assurance

Every significant feature must include PHPUnit Feature and/or Unit tests in `tests/Feature/` and `tests/Unit/`.

Before marking any task complete:
1. Run `php artisan test` and confirm all tests pass.
2. Check `php artisan route:list --except-vendor`.
3. Verify migrations (`php artisan migrate:status`).
4. Compile frontend assets (`npm run build`) and verify zero Vite errors.
5. Check mobile responsiveness (`390px`) and desktop layout (`1440px`).
6. Review security, SEO metadata, and query efficiency.

---

## 17. Mandatory Instructions for Antigravity & Future AI Agents

Whenever working on GyanPath:
1. **Read `DEVELOPER_GUIDE.md` first** before making any changes.
2. Inspect the existing codebase, routes, models, and components before creating new files.
3. Follow the established folder structure and naming conventions.
4. Reuse existing Blade components (`components/ui/`, `components/cards/`, `components/sidebar-tree.blade.php`, etc.) before creating new ones.
5. Style exclusively with Tailwind CSS utility classes and `@theme` tokens.
6. Keep all public pages server-rendered with Laravel Blade.
7. Include SEO metadata (`SeoMeta`), breadcrumbs, and proper `scopePublished()` filtering on every public route.
8. Prevent N+1 queries with eager loading (`with`, `withCount`).
9. Follow Laravel security best practices — never hardcode secrets or bypass authorization.
10. Do not add unnecessary Composer or npm dependencies.
11. Do not duplicate existing logic or modify unrelated modules.
12. Update `docs/` and `DEVELOPER_GUIDE.md` when architecture changes.
13. Run `php artisan test` and `npm run build` after changes, and report only verified results.
14. List all files created, modified, or deleted, explain key technical decisions, and state any outstanding issues honestly.
15. If a user request conflicts with this guide, explain the conflict and propose the safest maintainable alternative before proceeding.
