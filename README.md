# Tellglass website (CodeIgniter 4)

1:1 public site port of the former Sting9 TanStack/React marketing site, rebranded to **Tellglass**. Renders PHP views and calls the separate Tellglass **API** over HTTP.

Source reference (do not deploy): `../Sting9/sting9.org-main/sting9.org-main/sting9.org`

## Stack

- CodeIgniter 4.7
- PHP views + Tailwind CSS v4 (`npm run build:css`)
- Merriweather + Inter (Google Fonts)
- i18n: `en` (default, unprefixed), `de`, `fr` (`/de/...`, `/fr/...`)
- Content: markdown under `content/` (legal pages + learn courses)
- No local database — stats, leaderboard, and submissions use the API

## Configure

```bash
composer install
cp env.example .env
# app.baseURL = https://tellglass.org/
# api.baseURL = https://api.tellglass.org
php spark key:generate
git clone https://github.com/Tellglass/cdn.git public/cdn
npm install
npm run build:css
```

Local defaults in `.env`:

- site: `http://localhost:8081/`
- API: `http://localhost:8080`

`public/cdn` is gitignored. It is a clone of [Tellglass/cdn](https://github.com/Tellglass/cdn); production serves the same files from `https://cdn.tellglass.org/` via Cloudflare R2.

## Run

```bash
# terminal 1 — API
cd ../api && php spark serve --host localhost --port 8080

# terminal 2 — website
cd ../website && php spark serve --host localhost --port 8081
```

Open http://localhost:8081

Rebuild CSS after view class changes (writes into the CDN working tree):

```bash
npm run build:css
# or
npm run watch:css
```

Then commit and push **inside** `public/cdn` so R2 updates. Prefer CDN first, then app, when adding new asset paths.

Firefox DevTools may show a harmless “Declaration dropped” for Tailwind Preflight’s `-webkit-text-size-adjust` (Safari/iOS only). That is expected vendor-prefix noise, not a site bug.

## CDN assets

- Helper: `cdn_url('css/app.css')` — development → `/cdn/...`, production → `https://cdn.tellglass.org/...`
- Config: `App::$cdnBaseURL = 'https://cdn.tellglass.org/'`
- Layout under `public/cdn/`: `css/`, `js/`, `img/` (logo, favicons 16/32/ico, apple-touch-icon, android-chrome 192/512)
- Site manifest: `public/site.webmanifest` → CDN android-chrome icons; layout head uses `cdn_url('img/favicon-*.png')` etc.
- Always use `cdn_url(...)` in views — do not hardcode `/cdn/` or the CDN host

## Pages

| Path | Purpose |
| --- | --- |
| `/` | Home (hero, live stats, leaderboard, how it works, impact, threats) |
| `/about` | Name story (tell/glass), mission, approach, roadmap; EN/DE/FR in `app/Language/*/Site.php` (`about_story_p1`–`p3`) |
| `/contact` | Contact form — real `POST /contact` (JSON/`flash`); success UI only after HTTP OK. Do **not** mark with `data-mock-form` (that CDN helper fakes success and caused the old “success + 404” bug). Inbox delivery not wired yet. |
| `/partners` | **Commented out** — route, controller, sitemap, and UI links disabled; view kept as `app/Views/pages/partners.phpX` |
| `/dataset` | Dataset access / schema / examples |
| `/license` | ODC-BY-NC license |
| `/privacy`, `/terms`, `/security` | Localized markdown |
| `/stats` | Live dataset statistics |
| `/research` | Research hub |
| `/research/api-docs` | Swagger UI → public OpenAPI file `/api-docs.json` |
| `/submit/email`, `/submit/sms` | Submissions → `POST /api/v1/submissions` |
| `/learn` | Course selector |
| `/learn/individuals`, `/learn/professionals` | Course hubs |
| `/learn/.../{slug}` | Chapter pages (24 chapters) |
| `/sitemap.xml` | Dynamic XML sitemap (sitemaps.org protocol; all locales + learn chapters) |

Locale variants: prefix with `/de` or `/fr` (e.g. `/de/about`).

## SEO

- Shared head in `app/Views/layouts/main.php`: shortened meta description (≤155), `rel=canonical`, Open Graph (`og:title`, `og:description`, `og:image`, `og:url`, `og:type`, `og:site_name`), and Twitter Card tags
- Helpers: `canonical_url()`, `seo_truncate()` in `app/Helpers/tellglass_helper.php`
- Share image: `public/og-image.png` (1200×630); regenerate with `php scripts/generate-og-image.php`
- Sitemap (`app/Controllers/Sitemap.php`): UTF-8 `urlset` with schema location, entity-escaped `<loc>`, accurate `<lastmod>` (content/view mtime, not generation time), and `xhtml:link` hreflang + `x-default` alternates; omits invented `changefreq`/`priority`
- Crawlers: `public/robots.txt` lists `Sitemap: https://tellglass.org/sitemap.xml`
- Controllers may pass `$description` (and `$title`) for page-specific meta; Learn hubs/chapters use course metadata

## Layout

- `app/Views/layouts/main.php` — Header + Footer once
- Partials: `partials/header`, `partials/footer`, `partials/home/*`
- Language dropdown: owned only by `partials/header.php` (inline script). Do not re-bind `[data-lang-toggle]` in `cdn/js/app.js` — a second handler opens then re-hides the menu while leaving the chevron rotated (looked like a Firefox-only failure).
- Language files: `app/Language/{en,de,fr}/Site.php`
- Config: `app/Config/Tellglass.php` (`api.baseURL`, `submitEmail`)
- Client: `app/Libraries/ApiClient.php`

## Content

```
content/
  pages/{privacy,terms,security}.{en,de,fr}.md
  courses/individuals|professionals/metadata.json
  courses/individuals|professionals/*.md
```

## Security (public/.htaccess)

Lean CI4 front-controller rules plus light hardening: security headers, TRACE/TRACK forbid, deny of dotfiles and a short sensitive extension list (`env`, `htaccess`, `htpasswd`, `sql`, `bak`, `pem`, `key`, `log`). Public static files such as `/api-docs.json` are served normally (no blanket `*.json` deny). Scanner/honeypot path blocks from other projects are not used here.

## Deploy

Point the web root at `public/`. Set `api.baseURL` to the live API host. Ensure `public/cdn` is cloned on the server (or rely on production `cdn_url()` → `https://cdn.tellglass.org/`). Run `npm run build:css` and push the CDN repo so `css/app.css` is on R2 before or with the app deploy.

## Branding

Sting9 names, emails, and domains were renamed to Tellglass (`tellglass.org`, `@tellglass.org`, `api.tellglass.org`, `cdn.tellglass.org`). Social profile hrefs are placeholders (`#`) until Tellglass accounts exist. Logo file: `cdn/img/tellglass-logo.webp`.

## Legal / operator

Privacy, terms, and security pages name **Tellglass Research Initiative** as the operator (no LLC). Data is described as hosted on privately operated infrastructure in **Belgium**, under GDPR / Belgian law. Do not reintroduce former Sting9 operator (`nlsio LLC`) or Upsun/Switzerland hosting claims.
