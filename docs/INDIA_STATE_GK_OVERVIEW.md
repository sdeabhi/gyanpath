# All India State GK Subjects — Overview

## Scope
This module adds all **28 Indian States** and **8 Union Territories** (total **36 administrative entities**) strictly as **bilingual SEO-ready Subjects** under GyanPath's existing `state-gk` category.

> **Important Constraint:** Zero database schema changes or new migrations were introduced. It reuses the existing `categories` and `subjects` tables and Eloquent models (`App\Models\Category`, `App\Models\Subject`).

## Coverage Summary
- **28 Indian States:** Andhra Pradesh, Arunachal Pradesh, Assam, Bihar (`bihar-gk`), Chhattisgarh, Goa, Gujarat, Haryana, Himachal Pradesh, Jharkhand, Karnataka, Kerala, Madhya Pradesh, Maharashtra, Manipur, Meghalaya, Mizoram, Nagaland, Odisha, Punjab, Rajasthan, Sikkim, Tamil Nadu, Telangana, Tripura, Uttar Pradesh (`uttar-pradesh-gk`), Uttarakhand, West Bengal.
- **8 Union Territories:** Andaman and Nicobar Islands, Chandigarh, Dadra and Nagar Haveli and Daman and Diu (merged UT), Delhi (NCT), Jammu and Kashmir, Ladakh, Lakshadweep, Puducherry.
- **Total Subjects under `state-gk`:** `36` (zero duplicate slugs; existing `uttar-pradesh-gk` and `bihar-gk` slugs are reused to preserve existing chapters, lessons, and URLs).

## Standardized 38-Topic Planning Blueprint
`database/seeders/Data/India/state_gk_topics.php` defines the bilingual 38-topic syllabus structure as a planning reference for future chapter/lesson authoring. Empty chapters are **not** seeded to avoid thin SEO pages.

## Verification & Honesty Status
| Stage | Status |
|---|---|
| Database seeding architecture (subjects) | Ready |
| Bilingual EN/HI subject names, descriptions & unique SEO meta | Ready (`36/36`) |
| Detailed chapters, lessons & MCQs per state | Pending future authoring |
| Primary-source verification of capitals / changing stats / office holders | `baseline_review_required` (verify against official Government of India / State portals before publishing detailed lessons) |
