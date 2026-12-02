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
npm install
npm run build:css
```

Local defaults in `.env`:

- site: `http://localhost:8081/`
- API: `http://localhost:8080`

## Run

```bash
# terminal 1 — API
cd ../api && php spark serve --host localhost --port 8080

# terminal 2 — website
cd ../ci4site && php spark serve --host localhost --port 8081
```

Open http://localhost:8081

Rebuild CSS after view class changes:

```bash
npm run build:css
# or
npm run watch:css
```

## Pages

| Path | Purpose |
| --- | --- |
| `/` | Home (hero, live stats, leaderboard, how it works, impact, threats) |
| `/about` | Mission, approach, roadmap |
| `/contact` | Contact form (mock success, same as source) |
| `/partners` | Partnership application (mock success) |
| `/dataset` | Dataset access / schema / examples |
| `/license` | ODC-BY-NC license |
| `/privacy`, `/terms`, `/security` | Localized markdown |
| `/stats` | Live dataset statistics |
| `/research` | Research hub |
| `/research/api-docs` | Swagger UI → `/api-docs.json` |
| `/submit/email`, `/submit/sms` | Submissions → `POST /api/v1/submissions` |
| `/learn` | Course selector |
| `/learn/individuals`, `/learn/professionals` | Course hubs |
| `/learn/.../{slug}` | Chapter pages (24 chapters) |

Locale variants: prefix with `/de` or `/fr` (e.g. `/de/about`).

## Layout

- `app/Views/layouts/main.php` — Header + Footer once
- Partials: `partials/header`, `partials/footer`, `partials/home/*`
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

## Deploy

Point the web root at `public/`. Set `api.baseURL` to the live API host. Run `npm run build:css` in CI or before deploy so `public/assets/css/app.css` is present.

## Branding

Sting9 names, emails, and domains were renamed to Tellglass (`tellglass.org`, `@tellglass.org`, `api.tellglass.org`). Social profile hrefs are placeholders (`#`) until Tellglass accounts exist. Logo file: `public/tellglass-logo.webp`.
