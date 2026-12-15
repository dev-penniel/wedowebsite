# WeDo Collective — Website, Journal & Analytics

A production-ready rebuild of the WeDo Collective marketing site on Laravel and the TALL stack (Tailwind CSS, Alpine.js, Laravel, Livewire). The public site, journal, lead forms, admin dashboard, CMS and first-party analytics all run from a single application.

The original PHP site is preserved in `legacy/` for reference only. The Laravel application lives at the repository root.

---

## Stack

| Layer | Technology |
| --- | --- |
| Framework | Laravel 13 |
| UI | Blade, Tailwind CSS 4, Alpine.js, Livewire 4 |
| Build | Vite 7 |
| Database | MySQL in production, SQLite locally |
| Tests | Pest 5 |
| Charts | Chart.js |
| Mail | Laravel Mail (SMTP in production) |

Brand tokens and typography are defined in `resources/css/app.css` and the site stylesheets:

- Ink `#11110f`, paper `#f4f2ed`, orange `#fb5c18`, muted `#77766f`
- DM Sans for body copy, Space Grotesk for display type

---

## Requirements

- PHP 8.3+ with `pdo_mysql` (production) or `pdo_sqlite` (local)
- Composer 2
- Node.js 20+ and npm
- MySQL 8+ for production

---

## Local setup

```bash
composer install
cp .env.example .env
php artisan key:generate
```

For local development, point the database at SQLite (the repository's `.env` does this by default):

```dotenv
DB_CONNECTION=sqlite
# DB_DATABASE=database/database.sqlite
```

Create the database file, run migrations and seed demo content:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

The site is available at the configured `APP_URL` (for example `http://wedowebsite.test` under Herd).

### Demo accounts

Seeded from `WEDO_ADMIN_*` environment variables:

| Role | Email | Password |
| --- | --- | --- |
| Owner / administrator | `admin@wedocollective.co.za` | `password` (local default) |
| Editor (local/testing only) | `editor@wedocollective.co.za` | `password` |

> Change `WEDO_ADMIN_PASSWORD` before deploying. The editor demo account is never created in production.

The local seeder also generates 90 days of analytics demo data so the dashboard and charts have something to show. This is skipped outside `local` and `testing`.

---

## URLs

| URL | Purpose |
| --- | --- |
| `/` | Homepage |
| `/services` | Services overview (seven Uncomplicate-it service bands) |
| `/hosting` | Hosting interest page |
| `/journal` | Journal index |
| `/journal/{slug}` | Article |
| `/journal/category/{slug}` | Category archive |
| `/journal/tag/{slug}` | Tag archive |
| `/journal/author/{slug}` | Author archive |
| `/sitemap.xml` | XML sitemap |
| `/robots.txt` | Robots directives + sitemap |
| `/admin` | Admin dashboard (authentication required) |
| `/privacy-policy`, `/terms-and-conditions`, `/cookie-policy` | CMS legal pages |

Legacy URLs such as `/index.php`, `/hosting.php` and `/send-inquiry.php` are redirected with 301 responses. Redirects can also be managed from the admin area, where hits are counted.

---

## Admin

Sign in at `/admin/login`. The admin area includes:

- Dashboard with content, enquiry and analytics summaries
- Journal management: create, edit, publish, schedule, draft and delete articles
- Categories, tags and CMS page bodies in Markdown, plus journal articles in a visual rich-text editor
- Featured images, alt text, Open Graph fields, canonical URLs, robots directives and schema types
- Media library with uploads to the public disk
- Enquiry inbox for growth audits, hosting interest and AI verification submissions
- Site settings for branding, homepage copy, SEO defaults, contact details and integrations
- Navigation menus and redirects
- User management (owner only)
- First-party analytics dashboard with date ranges, comparisons, charts, top pages, sources, devices and countries (owner only)

### Roles

| Role | Access |
| --- | --- |
| `admin` (`is_admin = true`) | Everything, including settings, navigation, redirects, users and analytics |
| `editor` (`role = editor`) | Content, media and enquiries only |

Authorization is enforced with the `admin` and `owner` middleware aliases plus per-route middleware. Login attempts are rate limited.

---

## Content and SEO

- CMS page bodies are stored as Markdown and rendered with HTML stripped for safety. Journal articles use sanitized rich HTML from the visual editor (Quill), while legacy Markdown articles are converted for editing and rendering.
- Articles support featured images, image alt text, excerpts, categories, tags, authors and reading time.
- SEO fields include meta title/description, Open Graph title/description/image, canonical URL, robots directives and schema type.
- Canonical URLs, JSON-LD (`Organization`, `WebSite`, `WebPage`, `BlogPosting`, breadcrumbs), Open Graph and Twitter cards are emitted from `app/Support/Seo/SeoData.php` and `resources/views/partials/seo.blade.php`.
- The journal index, archives and article pages generate a table of contents from article headings.
- Search results are marked `noindex,follow`.
- `sitemap.xml` includes published pages and live articles; draft, future-dated and `show_in_sitemap = false` entries are excluded.
- `robots.txt` disallows `/admin` and points at the sitemap.

---

## First-party analytics

Analytics is collected server-side into the application database. There is no third-party tracker required.

- Endpoint: `POST /analytics/collect` (rate limited)
- Tracks page views, sessions, dwell time (heartbeats), custom events, landing/exit pages, referrers, UTM parameters, sources, devices, browsers, operating systems and country
- Stores a random visitor UUID and session token in first-party cookies; raw IP addresses are never stored (a salted hash may be used for spam prevention)
- Bot traffic is ignored
- Consent-aware: analytics is only recorded after the visitor accepts analytics cookies by default (`WEDO_ANALYTICS_REQUIRE_CONSENT=true`)
- Visitors can reopen **Cookie Settings** in the footer to change their choice
- The admin report supports today, 7-day, 30-day, 90-day, 12-month and custom ranges with totals, percentage changes, time series, top pages, sources, referrers, devices, browsers, operating systems, countries, events and recent sessions

Set `WEDO_ANALYTICS_ENABLED=false` to disable collection entirely. Google Analytics 4 / Tag Manager IDs can be configured in settings and load only after consent when provided.

Analytics records are aggregate and non-identifying. Do not add names, emails or other personal data to event metadata.

---

## Lead forms

Public forms are Livewire components:

- `App\Livewire\AuditForm` — three-step growth audit (used twice on the homepage)
- `App\Livewire\HostingForm` — hosting interest
- `App\Livewire\AiPopup` — ChatGPT verification popup

All forms include a honeypot field (`website_check`), server-side validation, rate limiting and a queued notification email to the address in **Settings → General → Enquiry notification email**. Enquiries are stored in the admin inbox.

---

## Testing

```bash
php artisan test
```

The Pest suite covers:

- Homepage, hosting page, CMS pages, legacy redirects and 404 behaviour
- Journal visibility, search, categories, tags, authors, rich-text/Markdown/TOC rendering and view counts
- Sitemap and robots output
- Livewire inquiry forms, validation and honeypot behaviour
- Admin authentication, roles, rate limiting and content/settings CRUD
- Analytics consent, page views, heartbeats, events and reporting
- Database-driven redirects and hit counting

Tests run against an in-memory SQLite database (see `phpunit.xml`).

---

## Production deployment

1. Create a MySQL database and a restricted database user.
2. Copy `.env.example` to `.env` and set:
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`
   - `APP_KEY` via `php artisan key:generate`
   - `DB_*` credentials
   - `MAIL_*` SMTP credentials and `MAIL_ENQUIRY_TO`
   - `WEDO_ADMIN_*` credentials (use a strong password)
   - `SESSION_SECURE_COOKIE=true` behind HTTPS
3. Install and build:

   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   php artisan migrate --seed --force
   php artisan storage:link
   ```

4. Cache configuration and routes:

   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

5. Point the web root at `public/`. Ensure `storage/` and `bootstrap/cache/` are writable by the web user.
6. Run a queue worker for email delivery if `QUEUE_CONNECTION` is not `sync`:

   ```bash
   php artisan queue:work --tries=3
   ```

7. Schedule Laravel's scheduler (cron entry) for future maintenance jobs:

   ```cron
   * * * * * cd /path/to/site && php artisan schedule:run >> /dev/null 2>&1
   ```

8. After deployment, verify `/`, `/services`, `/hosting`, `/journal`, `/sitemap.xml`, `/robots.txt` and `/admin/login`.

The application uses database-backed cache, sessions and queues in production. Run `php artisan migrate` on each deploy and clear cached settings only when configuration changes (`php artisan cache:clear`).

---

## Project structure

```
app/
  Http/Controllers/        Public, auth and admin controllers
  Http/Middleware/         Admin/owner authorization, security headers, redirects
  Livewire/                Public inquiry forms
  Models/                  Content, media, enquiries, navigation, analytics
  Services/                Media storage and enquiry notifications
  Support/Analytics/       Collection service, user-agent parsing and reporting
  Support/Seo/             SEO data and JSON-LD builders
config/wedo.php            Brand content defaults, settings definitions, analytics config
database/seeders/          Settings, admin, pages, blog, navigation, redirects, demo analytics
resources/css/             Brand tokens and site/admin/hosting/blog styles
resources/js/              Alpine bootstrap, analytics beacons and charts
resources/views/           Public site, journal, auth and admin Blade views
routes/web.php             Public, legacy, auth and admin routes
tests/Feature/             Pest coverage for the critical paths
```

---

## Notes

- Do not commit `.env`, credentials or production data.
- Analytics demo data is local-only; production starts with an empty analytics dataset.
- The `legacy/` directory is reference material and is not served by Laravel.
- Header styles live in `resources/css/header.css`. Navigation uses "The Seasons" when it is installed or licensed and loaded via the `@font-face` block in that file; otherwise it falls back to Cormorant Garamond from Google Fonts. The header logo uses the `site.logo` mark, displayed 50px tall on desktop and 44px on mobile; the bundled SVG has its viewBox trimmed to the artwork so the mark fills that height instead of floating in transparent padding.
- The homepage hero ecosystem is a self-contained SVG in `resources/views/partials/hero-ecosystem.blade.php`, styled by `resources/css/hero-ecosystem.css`. It is one connected scene rather than a card grid, uses only CSS/SVG animation (a 16-second chaos-to-growth loop with signal dots travelling from the hub), and falls back to the completed static scene under `prefers-reduced-motion`. `resources/js/app.js` ticks the "12" and "+148%" stats up from zero in step with that CSS loop; the markup already contains the final values, so the numbers stay correct without JS. The AI node is a generic shield badge labelled "ChatGPT Business — Verified workspace"; it deliberately carries no OpenAI or ChatGPT logo artwork.
