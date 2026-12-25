# GyanPath – Database Schema

## Entity Hierarchy
```text
categories (1) ──< subjects (1) ──< chapters (1) ──< topics (1) ──< lessons
                                                                       │
tags >────────────────────────── lesson_tag ───────────────────────────┘

subjects / chapters / topics ──< questions (1) ──< question_options
subjects / chapters ──< quizzes >── quiz_questions ──< questions
```

## Tables
1. **users**: Extended with `role` (`admin`, `editor`, `student`), `is_active`, `preferred_locale`.
2. **categories**: `slug` (unique), `name_en`, `name_hi`, `description_en`, `description_hi`, SEO meta fields, `status`, `sort_order`.
3. **subjects**: `category_id` (FK), `slug` (unique), `name_en`, `name_hi`, `description_en`, `description_hi`, SEO meta fields, `status`, `sort_order`.
4. **chapters**: `subject_id` (FK), `slug` (unique per subject), `title_en`, `title_hi`, `description_en`, `description_hi`, SEO meta fields, `status`, `sort_order`.
5. **topics**: `chapter_id` (FK), `slug` (unique per chapter), `title_en`, `title_hi`, `description_en`, `description_hi`, `status`, `sort_order`.
6. **lessons**: `topic_id` (FK), `author_id` (nullable FK), `slug` (unique), `content_type`, `title_en`, `title_hi`, `summary_en`, `summary_hi`, `content_en`, `content_hi`, SEO meta fields, `reading_time_minutes`, `status`, `sort_order`, `published_at`.
7. **questions**: `subject_id`, `chapter_id`, `topic_id`, `created_by` (nullable FKs), `difficulty`, `question_en`, `question_hi`, `explanation_en`, `explanation_hi`, `status`.
8. **question_options**: `question_id` (FK), `option_en`, `option_hi`, `is_correct`, `sort_order`.
9. **quizzes**: `subject_id`, `chapter_id` (nullable FKs), `slug` (unique), `title_en`, `title_hi`, `description_en`, `description_hi`, SEO meta fields, `duration_minutes`, `total_marks`, `passing_score`, `is_shuffled`, `status`, `sort_order`, `published_at`.
10. **quiz_questions**: `quiz_id` (FK), `question_id` (FK), `marks`, `sort_order`.
11. **tags**: `slug` (unique), `name_en`, `name_hi`.
12. **lesson_tag**: `lesson_id` (FK), `tag_id` (FK), composite primary key.
