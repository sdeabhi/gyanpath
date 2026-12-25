# State GK SEO Guide (Subjects)

## URL Pattern
All 36 State & Union Territory GK subjects use the existing clean, slug-based route:

```text
/subjects/{slug}
```

Examples:
- `/subjects/uttar-pradesh-gk` (preserved existing slug)
- `/subjects/bihar-gk` (preserved existing slug)
- `/subjects/maharashtra-gk`
- `/subjects/rajasthan-gk`
- `/subjects/andaman-and-nicobar-islands-gk`
- `/subjects/dadra-and-nagar-haveli-and-daman-and-diu-gk`
- `/subjects/jammu-and-kashmir-gk`
- `/subjects/ladakh-gk`

## Unique Bilingual Metadata
Every one of the 36 subjects provides unique, natural, exam-oriented metadata (verified by `tests/Feature/IndiaStateGKSubjectsTest.php`):
- `meta_title_en` — English SEO title (e.g., `Maharashtra GK in Hindi & English – History, Geography, Culture & MPSC`)
- `meta_title_hi` — Hindi Unicode Devanagari SEO title
- `meta_description_en` — Concise exam-focused summary without keyword stuffing
- `meta_description_hi` — Natural Hindi summary

## Rendering, Indexing & Sitemap
- All subject pages are server-rendered via Laravel Blade (`Frontend\SubjectController@show`).
- Non-production environments remain locked with `X-Robots-Tag: noindex, nofollow, noarchive, nosnippet`, `<meta name="robots">`, `Disallow: /` in `/robots.txt`, and `404` on `/sitemap.xml`.
- In `APP_ENV=production`, published subjects are automatically included in `/sitemap.xml`.
- Draft/archived subjects return HTTP `404` publicly and are excluded from sitemaps.

## Thin-Content Rule
Do not publish empty chapters or placeholder lessons just to hit a count. Author real, verified, bilingual content progressively per state via `/admin/chapters`, `/admin/topics`, and `/admin/lessons`.
