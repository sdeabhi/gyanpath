# State GK Subject Seeding Guide

## File Layout
```text
database/seeders/
├── Data/India/
│   ├── states.php              # 28 States (bilingual names, descriptions, SEO, provenance notes)
│   ├── union_territories.php   # 8 Union Territories (same schema)
│   └── state_gk_topics.php     # 38-topic syllabus blueprint (reference only)
└── India/
    ├── SeedsStateGKSubjects.php # Shared transactional non-overwrite trait
    ├── IndiaStateSeeder.php     # Seeds 28 State subjects under `state-gk`
    ├── UnionTerritorySeeder.php # Seeds 8 UT subjects under `state-gk`
    └── StateGKSubjectSeeder.php # Runs both seeders
```

## PowerShell Commands

Seed all 36 State & UT subjects (safe, idempotent, non-destructive):
```powershell
php artisan db:seed --class="Database\Seeders\India\StateGKSubjectSeeder"
```

Seed only the 28 States:
```powershell
php artisan db:seed --class="Database\Seeders\India\IndiaStateSeeder"
```

Seed only the 8 Union Territories:
```powershell
php artisan db:seed --class="Database\Seeders\India\UnionTerritorySeeder"
```

In production/shared environments, append `--force` only after reviewing the target database and taking a backup.

## Non-Overwrite Protection Policy
- New subjects are created once inside `DB::transaction()`.
- Existing subjects (including `uttar-pradesh-gk` and `bihar-gk`) are **never overwritten**. Only currently blank/null fields (`name_hi`, `description_*`, `meta_*`) are backfilled.
- Manually edited titles, descriptions, statuses, and SEO metadata created via `/admin/subjects` stay intact across repeated runs.
- `NavigationService::clearCache()` runs automatically after seeding so the header quick bar and sidebar update immediately.

## Data Freshness & Source Policy
- Do not hardcode current office holders (CMs/Governors), district counts, or post-2011 population figures inside seeders without primary-source verification.
- Every record in `states.php` and `union_territories.php` carries `verification_status => 'baseline_review_required'` and `source_org` metadata pointing to official Government of India / Ministry of Home Affairs / State Government portals (with zero fabricated URLs).
