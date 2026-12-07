# ViroLiving — shop & CMS (viroliving.com)

Laravel 12 · Filament 3 · Spatie Media Library / Translatable · GSAP + Lenis front end — the same stack and Viro design system as the viroworld.com company site, themed for ViroLiving (olive accent, Manrope headlines, Figtree, Libre Caslon accents, the Weave).
English (primary, `/`) and Bahasa Indonesia (`/id`).

## What's inside
- **Shop**: parallax home built from page sections, collections (Storage & Organizing, Tableware & Serveware, Fashion & Accessories, Home Accents), product pages with gallery, colours, stock and WhatsApp, slide-in cart, checkout with delivery zones (free over a threshold, international flat rate), order page with bank-transfer / WhatsApp instructions. Midtrans Snap (QRIS, e-wallets, virtual accounts, cards) switches on when `MIDTRANS_SERVER_KEY` and `MIDTRANS_CLIENT_KEY` are set; payment webhook at `/payments/midtrans/notify`.
- **CMS** (`/admin`, same look and structure as the Viro CMS): orders (status, payment, courier & tracking, CSV export), products (price, compare-at, stock, colours, photos, SEO), collections, page builder (hero, statement, collections, products grid/rail, trust strip, horizontal story, image + text, gallery, FAQ, CTA …), journal, FAQs, enquiries, subscribers, media library, menus, site settings (Shop tab: delivery rates, bank details, order email), SEO overview, redirects, 404 monitor, users & roles.
- **SEO & GEO**: per-language SEO fields with live analysis, Product JSON-LD with Offer (IDR price, stock), ItemList for collections, XML sitemaps with hreflang + images, `llms.txt` / `llms-full.txt`, staging "discourage indexing" switch.
- **Catalogue**: 35 launch products with photos from the official ViroLiving / Viroforms stores on Tokopedia and Shopee (`database/seeders/catalogue.php`, photos in `database/seed-media`). Stock levels and bank details are placeholders — set them in the CMS.

## Local
```bash
composer install && npm ci && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed && php artisan storage:link
php artisan serve
```

## Deploy (Hostinger VPS)
`deploy/hostinger/builder-compose.yml` builds the image on the VPS from GitHub; `deploy/hostinger/docker-compose.yml` runs web + MariaDB + daily backups behind the existing Traefik. The container migrates, seeds an empty database (catalogue included) and ensures the admin account on start.
