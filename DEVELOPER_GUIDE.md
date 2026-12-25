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
| `app/Http/Controllers/Admin/` | Protected admin CRUD & module controllers (`AuthController`, `DashboardController`, `InteractsWithAdminCrud`, `CategoryController`, `SubjectController`, `ChapterController`, `TopicController`, `LessonController`, `TagController`, `QuestionController`, `QuestionOptionController`, `QuizController`, `UserController`, `ModuleController`) |
| `app/Http/Controllers/ApiDocsController.php` | Environment- and admin-gated Swagger UI (`/api/docs`) and OpenAPI JSON (`/api/openapi.json`) |
| `app/Http/Middleware/` | `SetLocale`, `EnsureUserIsAdmin` |
| `app/Http/Requests/` | Form Request validation (`Admin/*`, `Frontend/*`) — mandatory for all write and filtered-search endpoints |
| `app/Http/Resources/` | Explicit API serialization layer (use for external/public `/api/v1/` payloads to decouple DB schema and prevent sensitive data leaks) |
| `app/Models/` | Eloquent models, casts, scopes, and relationships |
| `app/Policies/` | Model-level authorization policies |
| `app/Services/` | Meaningful domain logic (`Content/NavigationService`, `Quiz/QuizService`) |
| `app/Support/` | Shared traits, helpers & value objects (`HasBilingualAttributes`, `SeoMeta`, `PaginationHelper`, `OpenApiSpecBuilder`) |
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
- **UI Primitives (`components/ui/`):** `alert.blade.php`, `button.blade.php` (`primary`, `secondary`, `compact`), `empty-state.blade.php`, `pagination.blade.php`, `section-header.blade.php`
- **Cards (`components/cards/`):** `subject-card.blade.php`, `exam-card.blade.php`, `practice-card.blade.php`, `feature-card.blade.php`, `quiz-card.blade.php`
- **Home & Learning Blocks:** `home/hero.blade.php`, `subject/stat-card.blade.php`, `subject/chapter-card.blade.php`, `lesson/callout.blade.php`, `lesson/quick-mcq.blade.php`, `lesson/pagination.blade.php`
- **Admin Components (`components/admin/`):** `data-table.blade.php`, `page-header.blade.php`, `sidebar.blade.php`, `sidebar-nav.blade.php`, `stat-card.blade.php`, `status-badge.blade.php`, `topbar.blade.php`, and form primitives (`admin/form/`: `actions`, `checkbox`, `errors`, `input`, `section`, `select`, `seo-fields`, `textarea`)
- **SEO & Placeholders:** `seo-meta.blade.php`, `ad-slot.blade.php`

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
- Dynamic XML Sitemap (`/sitemap.xml` via `SitemapController`, production-only) and dynamic `/robots.txt` (`RobotsController` — **never** restore a static `public/robots.txt`)
- **Non-Production No-Index Lock:** Outside `APP_ENV=production`, every response enforces `X-Robots-Tag: noindex, nofollow, noarchive, nosnippet`, `<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">`, `Disallow: /` in `/robots.txt`, and `404` on `/sitemap.xml` so dev/staging/temporary domains can never be indexed.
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

## 10. High-Security Standards (Defense-in-Depth)

Security is mandatory on **every** route, controller, API endpoint, query, form, view, upload, and configuration — never bolted on afterward. Apply defense-in-depth assuming every external input is untrusted.

### 10.1 Authentication, Sessions & Credentials
- Use Laravel's built-in authentication only — **never** build custom password checking, token signing, or session handling.
- Enforce strong password hashing (Bcrypt/Argon2id via Laravel `hashed` cast) and strong password validation rules (`Password::min(12)->letters()->mixedCase()->numbers()->symbols()` in production flows).
- Regenerate the session ID on login (`$request->session()->regenerate()`) and invalidate + regenerate the CSRF token on logout.
- Production session cookie flags: `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`, `SESSION_SAME_SITE=lax` (or `strict` for admin-only apps), and encrypted sessions where sensitive state is stored.
- Verify `is_active === true` on every authenticated admin request (`EnsureUserIsAdmin` and `ApiDocsController`).
- Rate-limit login and credential endpoints (currently `throttle:5,1` on `POST /admin/login`); add stricter IP+email throttling for public auth/reset flows.
- Create or reset admin accounts exclusively via `php artisan gyanpath:create-admin` or authenticated admin flows — **never** hardcode credentials, API keys, or secrets in code, seeders, tests, or docs.

### 10.2 Authorization & Least Privilege
- Protect every admin web and JSON route with `['auth', 'admin']` middleware (`routes/admin.php`).
- **Fail closed by default:** New routes must explicitly declare whether they are public; all mutating and internal routes require authentication and authorization.
- Enforce object-level authorization via **Policies** / **Gates** and Form Request `authorize()` to prevent **IDOR / BOLA** (Insecure Direct Object / Broken Object Level Authorization).
- Never rely on hidden UI buttons or client-supplied fields (`role`, `user_id`, `is_active`, `status`, `published_at`) for authorization or privilege changes — always assign privileged attributes server-side.
- Protect critical accounts (prevent admin self-deletion, which returns `422` via `respondError()`, and prevent removing the last active admin).
- Keep `/api/docs` and `/api/openapi.json` restricted to active admins in production (`ApiDocsController::authorizeAccess()`).

### 10.3 Input Validation & Injection Prevention
- Validate **100%** of request inputs (body, route params, query strings, headers) via dedicated **Form Requests** with explicit type, format, range, `in:`/enum, and `max:` length rules.
- Always use explicit `$fillable` allowlists on Eloquent models — **never** use `$guarded = []` or pass `$request->all()` into `create()` / `update()`.
- Always use Eloquent / Query Builder parameter binding. **Never** interpolate user input into `whereRaw()`, `orderByRaw()`, `selectRaw()`, or `DB::raw()`.
- Whitelist every dynamic query field (`$searchableColumns`, `$exactFilters`, `$allowedSorts`, `$defaultDirection` in `InteractsWithAdminCrud`) and clamp pagination sizes (`PaginationHelper::perPage()`).
- Escape SQL `LIKE` wildcards (`%`, `_`, `\`) when building strict literal searches so users cannot trigger expensive wildcard-flood queries; enforce max search length.
- Guard slug, URL, and redirect parameters against open redirects (allow only relative paths or verified named routes, never arbitrary `?redirect=` URLs).

### 10.4 Output Encoding, XSS & Data Exposure Prevention
- Render all dynamic data in Blade using escaped `{{ }}` output. **Never** output untrusted or user-supplied HTML with `{!! !!}`.
- If rich-text lesson HTML is ever edited by admins/authors, sanitize it on write **and** escape/purify with a strict tag/attribute allowlist (strip `<script>`, `<iframe>`, `on*` handlers, `javascript:` URLs).
- Hide sensitive attributes on models (`$hidden`: `password`, `remember_token`, secrets) and prefer explicit API Resources (`app/Http/Resources/`) for public/external APIs so internal columns, audit metadata, or PII never leak unintentionally.
- Keep admin JSON responses strictly free of secrets, environment variables, internal file paths, SQL queries, and stack traces.

### 10.5 CSRF, CORS & HTTP Security Headers
- Keep CSRF protection enabled on all session-authenticated web and admin JSON mutations (`@csrf` in forms, `X-CSRF-TOKEN` / `X-XSRF-TOKEN` for AJAX calls). Never disable CSRF globally.
- Configure CORS with an explicit origin allowlist (`config/cors.php`) — **never** combine `allowed_origins: ['*']` with `supports_credentials: true`.
- Configure production HTTP security headers (via web server / Hostinger `.htaccess` or middleware):
  - `Strict-Transport-Security: max-age=31536000; includeSubDomains` (HTTPS only)
  - `X-Content-Type-Options: nosniff`
  - `X-Frame-Options: SAMEORIGIN` (or `DENY`)
  - `Referrer-Policy: strict-origin-when-cross-origin`
  - `Permissions-Policy: camera=(), microphone=(), geolocation=()`
  - `Content-Security-Policy` scoped to `'self'` and approved asset/font origins (compatible with Vite production builds; avoid `unsafe-eval`).

### 10.6 Rate Limiting & Abuse Prevention
- Apply explicit rate limits to prevent brute-force, scraping, and DoS:
  - Auth endpoints (`POST /admin/login`, password resets): strict (`throttle:5,1` or tighter named limiter).
  - Admin mutating APIs: reasonable per-user limiter to prevent accidental loops or abuse.
  - Public search and future `/api/v1/` endpoints: per-IP named limiter (`RateLimiter::for(...)`).
  - File uploads / expensive exports: tight per-user + per-IP limiters.
- Clamp `per_page` (`min`/`max` in `config/gyanpath.php`) and enforce max request payload sizes at both PHP (`post_max_size`, `upload_max_filesize`) and web server layers.

### 10.7 File Upload & Media Security
- Validate uploads server-side by **both** extension and actual detected MIME type (`mimes:jpg,jpeg,png,webp` + `mimetypes:...`), never trusting client headers or filenames.
- Enforce strict max file size and image dimension caps to prevent memory exhaustion / decompression bombs.
- Generate random UUID filenames; never store uploaded files under user-supplied names or allow executable extensions (`.php`, `.phar`, `.sh`, `.html`, `.js`, unsanitized `.svg`).
- Store private files outside `public/` and serve them through authorized streaming responses with `Content-Disposition: attachment` and `X-Content-Type-Options: nosniff` where appropriate.

### 10.8 Secrets, Error Handling, Logging & Auditing
- **Never** commit `.env`, `.env.backup`, private keys, or database dumps. Rotate credentials immediately if exposed.
- Set `APP_ENV=production` and `APP_DEBUG=false` in production; return generic error messages (`4xx`/`5xx`) with zero stack traces, SQL snippets, or class names.
- Never log passwords, tokens, session IDs, cookies, `Authorization` headers, or sensitive PII.
- Log security-relevant events (failed/successful admin logins, permission denials, user role/status changes, bulk deletes, and critical admin CRUD actions) with actor ID, target ID, IP, timestamp, and action name.
- Run `composer audit` and `npm audit` periodically and before production releases to catch known dependency vulnerabilities.
- Always enforce **HTTPS** in production and verify SSL certificates on outbound HTTP/database connections where supported.

### 10.9 Future External / Mobile Token Auth
- Current admin JSON endpoints use same-origin `web` session + CSRF authentication (`auth`, `admin`).
- If a separate mobile app or third-party integration is ever introduced, use **Laravel Sanctum** with:
  - Least-privilege scoped token abilities.
  - Explicit token expiration and revocation on logout/password change.
  - Hashed token storage (Sanctum default).
  - Never invent custom JWT or static shared API key schemes.

---

## 11. Backend & API Engineering Standards (Production-Grade)

GyanPath is **SSR-first** for public SEO pages, while providing clean, predictable, secure JSON APIs for admin management, interactive widgets, Swagger docs, and future mobile/client integrations.

### 11.1 Content Negotiation & Route Organization
- **Admin Dual SSR + JSON Endpoints (`routes/admin.php`):** Use `App\Http\Controllers\Admin\InteractsWithAdminCrud` so every resource supports both Blade HTML redirects and structured JSON when `Accept: application/json` (`$request->wantsJson()`).
- **Future Public / Client APIs (`routes/api.php`):** Prefix and version under `/api/v1/` (e.g., `/api/v1/subjects`, `/api/v1/lessons/{slug}`). Keep routes RESTful, noun-based, plural, and lowercase-kebab-case.
- **Avoid Breaking Changes:** Never rename, remove, or change the type of existing JSON response keys without a new API version (`/api/v2/`).

### 11.2 Standardized Response Envelopes & HTTP Status Codes
Every JSON endpoint **must** return a consistent structure and accurate HTTP status code:

| Operation | Status | JSON Envelope | Helper |
|---|---|---|---|
| Paginated list (`GET /...`) | `200 OK` | `{ "data": [...], "meta": {...}, "links": {...} }` | `PaginationHelper::toJsonResponse()` |
| Single resource (`GET /.../{id}`) | `200 OK` | `{ "data": {...} }` | `$this->respondShow($model)` |
| Created (`POST /...`) | `201 Created` | `{ "message": "...", "data": {...} }` | `$this->respondCreated(...)` |
| Updated (`PUT`/`PATCH /.../{id}`) | `200 OK` | `{ "message": "...", "data": {...} }` | `$this->respondUpdated(...)` |
| Deleted (`DELETE /.../{id}`) | `200 OK` | `{ "message": "..." }` | `$this->respondDeleted(...)` |
| Validation / domain error | `422 Unprocessable Entity` | `{ "message": "...", "errors": {...} }` | Form Request / `$this->respondError(...)` |
| Unauthenticated | `401 Unauthorized` | `{ "message": "Unauthenticated." }` | Auth middleware |
| Forbidden / inactive user | `403 Forbidden` | `{ "message": "..." }` | `EnsureUserIsAdmin` / Policy |
| Resource not found | `404 Not Found` | `{ "message": "..." }` | Route model binding |
| Conflict (duplicate/state error) | `409 Conflict` | `{ "message": "..." }` | Explicit domain check |
| Rate limit exceeded | `429 Too Many Requests` | `{ "message": "Too Many Requests." }` | `throttle` middleware |
| Unexpected server error | `500 Internal Server Error` | `{ "message": "Server Error." }` | Exception handler (`APP_DEBUG=false`) |

> **Rule:** Never return HTTP `200 OK` with an error payload (`{ "success": false }`). Always use proper HTTP status codes.

### 11.3 Pagination, Filtering, Search & Safe Sorting Contract
Every list API and table view **must** use `App\Support\PaginationHelper` and `InteractsWithAdminCrud::applyIndexFilters()`:
- **Standard Query Params:**
  - `q` — search term across explicitly allowlisted `$searchableColumns`
  - `status` — validated strictly against `ContentStatus::values()`
  - Resource-specific exact filters — mapped via `$exactFilters` (`queryParam => db_column`), with safe `'true'`/`'false'` boolean coercion
  - `sort` — validated strictly against `$allowedSorts` (falls back to `$defaultSort`)
  - `direction` — validated strictly against `['asc', 'desc']` (falls back to `$defaultDirection`)
  - `page` and `per_page` — clamped to `config('gyanpath.pagination.min')`..`config('gyanpath.pagination.max')` (`1`..`100`)
- **Zero Dynamic SQL Injection:** Never forward raw query parameter names or values directly to `orderBy()` or column names in `where()`.
- **Database Indexes:** Every column listed in `$exactFilters`, `$allowedSorts`, or frequently searched paths must have an appropriate database index.
- **Keep Filters in Sync:** Whenever a controller adds a filter or sort field, update the shared filter UI (`resources/views/admin/modules/index.blade.php`), bilingual labels (`lang/{en,hi}/admin.php`), `OpenApiSpecBuilder`, and Feature tests together.

### 11.4 Form Requests, DTOs, API Resources & Transactions
- **Thin Controllers:** Controllers orchestrate Request → Service/Eloquent → Response. Keep reusable domain logic in `app/Services/`.
- **Strict Validation:** Put every `store`/`update` rule set in `app/Http/Requests/Admin/` or `app/Http/Requests/Frontend/`. Validate foreign keys with `exists:`, unique fields with `Rule::unique(...)->ignore($id)`, enums with `Rule::enum(...)`, and string lengths with `max:`.
- **API Resources:** For new public/external `/api/v1/` endpoints, transform models with `app/Http/Resources/*Resource.php` so response contracts are explicit, typed, and never leak unintended columns.
- **Database Transactions:** Wrap multi-table or dependent writes (e.g., creating a question with options, syncing quiz questions/tags, deleting parent records with side effects) inside `DB::transaction()`.
- **Explicit Column Selection & Eager Loading:** Use `select([...])`, `with([...])`, and `withCount([...])` on list endpoints to prevent N+1 queries and avoid loading large `content_en`/`content_hi` blobs in index responses when not needed.
- **Idempotency & HTTP Safety:** `GET`/`HEAD` requests must never mutate state. `PUT`/`PATCH`/`DELETE` operations must behave predictably when retried.

### 11.5 OpenAPI 3.0.3 / Swagger Documentation
- `app/Support/OpenApiSpecBuilder.php` is the single source of truth for the OpenAPI 3.0.3 specification served at `/api/openapi.json` and rendered at `/api/docs`.
- **Sync Rule:** Update `OpenApiSpecBuilder.php` in the same change whenever you add/remove an endpoint, alter query filters or sort keys, change validation rules, or modify response payloads/status codes.
- Verify access restrictions remain tested (`tests/Feature/ApiDocsTest.php`).

### 11.6 Caching, Reliability & Observability
- Cache read-heavy, slowly changing public queries (navigation trees, sitemap, subject hubs) using Laravel Cache with explicit invalidation on admin mutations.
- Keep `/up` health check lightweight and free of sensitive config/database details.
- Set `queue` jobs only for genuinely slow/async work (bulk emails, large imports, sitemap rebuilds) with idempotent handlers and bounded retries.
- Return consistent `Content-Type: application/json` error payloads for `/api/*` and `Accept: application/json` requests (`bootstrap/app.php` exception rendering as the API surface grows).

---

## 12. Database and Data Management

- Use sequential, non-destructive migrations (`database/migrations/`). **Never** run `migrate:fresh` or `migrate:reset` against shared/production data.
- Always enforce foreign keys, appropriate `onDelete` behavior, unique slug constraints, and composite indexes matching real `WHERE` + `ORDER BY` query patterns.
- Enforce `ContentStatus` (`draft`, `published`, `archived`) via `scopePublished()` on **every** public web and API query so unpublished content never leaks.
- Use `DB::transaction()` for multi-step mutations and `lockForUpdate()` when modifying counters or competing records to prevent race conditions.
- Keep relational data normalized; avoid unstructured JSON for relational entities.
- Select only required columns on high-traffic index/list queries; avoid `SELECT *` for heavy text tables.
- Maintain verified, encrypted, off-server database backups and test restore procedures periodically.

---

## 13. Accessibility

- Use semantic HTML5 landmarks (`<header>`, `<nav>`, `<main>`, `<aside>`, `<article>`, `<footer>`).
- Maintain visible focus states, sufficient color contrast (`#006D44` / `#1E293B` on `#FFFFFF`), descriptive link text, and `aria-label` on icon-only buttons.
- Keep mobile interactive targets at least `44px` tall/wide (`min-h-[44px]`).

---

## 14. Search and Content Discovery

- Search covers published subjects, chapters, topics, and lessons across both `_en` and `_hi` fields via `SearchController` and `SearchRequest`.
- Validate query length, escape wildcard abuse where appropriate, paginate results via `PaginationHelper`, and keep `/search` marked `noindex, follow`.
- Do not introduce external search engines (Elasticsearch/Algolia) unless database scale genuinely requires it.

---

## 15. Hosting and Deployment Standards (Hostinger Premium)

- Set the web server document root to `public/` — **never** expose `.env`, `vendor/`, `storage/`, or `app/` publicly.
- Build production assets locally (`npm run build`) or in CI if Node.js is unavailable on shared hosting, and deploy `public/build/`.
- Verify PHP version (`8.3+`), required extensions (`pdo_mysql`, `mbstring`, `intl`, `openssl`, `gd`, `zip`), and `storage:link` availability before deploying.
- In production, set `APP_ENV=production`, `APP_DEBUG=false`, HTTPS `APP_URL`, secure session cookies (`SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`), and run `php artisan optimize` (config, route, view caching).
- Verify HTTP security headers, firewall/IP restrictions on remote DB access (never leave MySQL open to `Any IP address` in production), and strict file permissions (`644` files, `755` directories, writable `storage/` and `bootstrap/cache/` only).
- Maintain regular MySQL database and `.env` backups.

---

## 16. Coding Standards

- Follow **PSR-12** (`vendor/bin/pint --test` is mandatory before finishing backend changes).
- Use Laravel naming conventions: singular models (`Lesson`), plural tables (`lessons`), descriptive controller/service methods, and named routes.
- Centralize shared configuration in `config/gyanpath.php`, statuses/types in `app/Enums/`, pagination envelopes in `PaginationHelper`, API docs in `OpenApiSpecBuilder`, and UI text in `lang/`.
- Keep methods small, single-purpose, strictly typed (parameters and return types), and free of dead code or unexplained magic values.

---

## 17. Testing and Quality Assurance

Every significant feature or API change must include PHPUnit Feature and/or Unit tests in `tests/Feature/` and `tests/Unit/`.

Required coverage for backend & API endpoints:
- Unauthenticated (`401`/redirect), non-admin (`403`), and admin (`200`/`201`) access.
- Validation failures (`422`) and mass-assignment/privilege-escalation attempts.
- Dynamic filtering, search, pagination clamping, and SQL-injection-safe sort whitelisting.
- JSON response envelope (`data`, `meta`, `links`) and accurate HTTP status codes.
- `scopePublished()` isolation (draft/archived items never leak to public pages/APIs).
- OpenAPI spec access restrictions in production (`ApiDocsTest`).

Before marking any task complete:
1. Run `vendor/bin/pint --test` and fix any PSR-12 issues.
2. Run `php artisan test` and confirm all tests pass.
3. Check `php artisan route:list --except-vendor`.
4. Verify migrations (`php artisan migrate:status`).
5. Compile frontend assets (`npm run build`) and verify zero Vite errors.
6. Check mobile responsiveness (`390px`) and desktop layout (`1440px`) for UI changes.
7. Run `composer audit` / `npm audit` when dependencies change.

---

## 18. Production Go-Live Security & API Checklist

Verify every item before deploying a release to production:
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, HTTPS enforced, `SESSION_SECURE_COOKIE=true`, `SESSION_HTTP_ONLY=true`.
- [ ] Zero secrets/credentials committed in Git; remote DB access restricted to known IPs / localhost.
- [ ] All admin & mutating routes protected by `auth` + `admin` (+ Policies for object-level access).
- [ ] Rate limiting enabled on login, auth, search, uploads, and public APIs.
- [ ] All dynamic filters, sort fields, and `per_page` values strictly allowlisted and clamped.
- [ ] No `{!! !!}` on untrusted HTML, no `$guarded = []`, no raw SQL interpolation, no stack traces in JSON errors.
- [ ] `/api/docs` and `/api/openapi.json` restricted to active admins in production and synced with real endpoints.
- [ ] Dynamic `/robots.txt` allows public indexing and `/sitemap.xml` returns `200` XML only when `APP_ENV=production`.
- [ ] Security headers (`HSTS`, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `CSP`) active.
- [ ] `vendor/bin/pint --test`, `php artisan test`, `npm run build`, and `composer audit` clean.
- [ ] Verified MySQL backup taken before running any non-destructive migration.

---

## 19. Mandatory Instructions for Antigravity & Future AI Agents

Whenever working on GyanPath:
1. **Read `DEVELOPER_GUIDE.md` first** before making any changes.
2. Inspect the existing codebase, routes, models, traits, and components before creating new files.
3. Follow the established folder structure and naming conventions.
4. Reuse existing Blade components (`components/ui/`, `components/cards/`, `components/admin/form/`, `components/sidebar-tree.blade.php`, etc.) before creating new ones.
5. Reuse `InteractsWithAdminCrud`, `PaginationHelper`, and `OpenApiSpecBuilder` for all admin/table APIs — keep Swagger docs in sync with code changes.
6. Style exclusively with Tailwind CSS utility classes and `@theme` tokens.
7. Keep all public pages server-rendered with Laravel Blade.
8. Include SEO metadata (`SeoMeta`), breadcrumbs, and proper `scopePublished()` filtering on every public route.
9. Prevent N+1 queries with eager loading (`with`, `withCount`) and wrap multi-table writes in `DB::transaction()`.
10. Apply high-security checks on **every** backend/API change: Form Request validation, auth/authz enforcement, `$fillable` allowlists, safe sort/filter whitelists, rate limiting on sensitive routes, zero sensitive data leaks, and zero hardcoded secrets.
11. Do not add unnecessary Composer or npm dependencies.
12. Do not duplicate existing logic or modify unrelated modules.
13. Update `docs/` and `DEVELOPER_GUIDE.md` when architecture or API contracts change.
14. Run `vendor/bin/pint --test`, `php artisan test`, and `npm run build` after changes, and report only verified results.
15. List all files created, modified, or deleted, explain key technical decisions, and state any outstanding issues honestly.
16. If a user request conflicts with this guide or weakens security, explain the conflict/risk and propose the safest maintainable alternative before proceeding.
