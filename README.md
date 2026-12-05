# Viro — company profile website & CMS

Laravel 12 · Filament 3 · Spatie Media Library / Translatable · GSAP + Lenis front end.
English (primary, `/`) and Bahasa Indonesia (`/id`).

## What's inside
- **Front end**: parallax home, pinned brand-ecosystem takeover, horizontal project showcase, Weave supergraphic drawn live from the design-system geometry, brand pages themed per portfolio brand (ViroBuild, ViroFab, ViroLiving, Viro Experience), projects (filters + map), materials, venues, journal, search, enquiry & sample-request form.
- **CMS** (`/admin`): page builder with 21 designed sections, brands, products, projects, venues, journal, FAQs, menus, media library (alt text per language, folders), enquiries (status, owner, notes, CSV), subscribers, site settings, users & roles (super_admin, editor, author).
- **SEO & GEO**: per-language SEO title/description/focus keyphrase, live SEO + readability analysis (Yoast-style), Google preview, OG/X tags, canonical, robots/noindex, cornerstone, schema.org JSON-LD @graph (Organization, WebSite+SearchAction, Breadcrumbs, Brand, Product, CreativeWork, Article, Place, FAQPage), XML sitemaps with hreflang + images, robots.txt, `llms.txt` / `llms-full.txt`, redirect manager (301/302/307/410, regex), 404 monitor, SEO overview dashboard, site-wide "discourage indexing" switch for staging.

## Local
```bash
composer install && npm ci && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
```

## Deploy (Hostinger VPS)
Push to `main` → GitHub Actions builds `ghcr.io/indrakrona/viro-web:main` → Hostinger Docker Manager project `viro-staging` uses `deploy/hostinger/docker-compose.yml`. The container migrates, seeds an empty database and ensures the admin account on start.
