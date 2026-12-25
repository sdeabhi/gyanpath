# GyanPath – Routing

Routes are registered in `bootstrap/app.php` using Laravel 13's `Application::configure()->withRouting(...)`.

## Public Routes (`routes/web.php`)
| Method | URI | Name | Controller |
|---|---|---|---|
| GET | `/` | `home` | `Frontend\HomeController` |
| GET | `/locale/{locale}` | `locale.switch` | `Frontend\LocaleController` |
| GET | `/categories` | `categories.index` | `Frontend\CategoryController@index` |
| GET | `/categories/{category:slug}` | `categories.show` | `Frontend\CategoryController@show` |
| GET | `/subjects/{subject:slug}` | `subjects.show` | `Frontend\SubjectController@show` |
| GET | `/subjects/{subject:slug}/{chapter:slug}` | `chapters.show` | `Frontend\ChapterController@show` |
| GET | `/lessons/{lesson:slug}` | `lessons.show` | `Frontend\LessonController@show` |
| GET | `/quizzes` | `quizzes.index` | `Frontend\QuizController@index` |
| GET | `/quizzes/{quiz:slug}` | `quizzes.show` | `Frontend\QuizController@show` |
| GET | `/search` | `search` | `Frontend\SearchController` |
| GET | `/sitemap.xml` | `sitemap` | `Frontend\SitemapController` |

## Admin Routes (`routes/admin.php`)
Prefixed with `/admin` and route name prefix `admin.`:
| Method | URI | Name | Middleware | Controller |
|---|---|---|---|---|
| GET | `/admin/login` | `admin.login` | `web` | `Admin\AuthController@showLoginForm` |
| POST | `/admin/login` | `admin.login.submit` | `web` | `Admin\AuthController@login` |
| POST | `/admin/logout` | `admin.logout` | `web`, `auth` | `Admin\AuthController@logout` |
| GET | `/admin` | `admin.dashboard` | `web`, `auth`, `admin` | `Admin\DashboardController` |
