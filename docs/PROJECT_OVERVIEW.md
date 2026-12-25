# GyanPath – Project Overview

**GyanPath** is a bilingual (English and Hindi) educational and competitive examination preparation platform built with **Laravel 13**, **Blade Templates**, and **Tailwind CSS v4**.

## Target Audience
- Aspirants preparing for Indian government and competitive examinations (SSC, Banking, Railway, Police, State PSC, etc.).
- Students seeking structured general knowledge and academic study material.

## Core Capabilities (Foundation)
- **Structured Hierarchy**: `Category -> Subject -> Chapter -> Topic -> Lesson`
- **Practice & Assessment**: `Question -> QuestionOption` and `Quiz <-> Question` (`quiz_questions`)
- **Bilingual Support**: English (`en`, default) and Hindi (`hi`) across UI strings (`lang/en`, `lang/hi`) and database content (`_en` / `_hi` columns).
- **SEO-First Rendering**: Server-rendered Blade templates, clean slugs, canonical URLs, Open Graph/Twitter metadata, XML sitemap (`/sitemap.xml`), and `robots.txt`.
- **Admin Foundation**: Session-based authentication using Laravel's built-in `Auth` + `EnsureUserIsAdmin` middleware and `access-admin` gate.
