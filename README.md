# Tellglass website

Public site built with **CodeIgniter 4**. It renders pages and calls the separate Tellglass **API** over HTTP.

This is not the React/TanStack fork. That archive (if present) lives in `../website-react-archive` and can be deleted once you no longer need it.

## Stack

- CodeIgniter 4
- Views + CSS (`public/assets/css/tellglass.css`) matching the Sting9 light slate/amber look (Merriweather + Inter)
- No local database — submissions and stats come from the API

## Configure

```bash
cp env.example .env
# api.baseURL = https://api.tellglass.org
# app.baseURL = https://tellglass.org/
php spark key:generate
```

Local defaults in `.env`:

- site: `http://localhost:8081/`
- API: `http://localhost:8080`

## Run

```bash
# terminal 1 — API
cd ../api && php spark serve --host localhost --port 8080

# terminal 2 — website
cd ../website && php spark serve --host localhost --port 8081
```

Open http://localhost:8081

## Pages

| Path | Purpose |
| --- | --- |
| `/` | Home + live stats snapshot |
| `/submit/email` | Email submission form → `POST /api/v1/submissions` |
| `/submit/sms` | SMS submission form |
| `/stats` | Stats + leaderboard |
| `/about` | Project blurb |
| `/contact` | Contact + submit inbox |

## Deploy

Point the web root at `public/`. Set `api.baseURL` to the live API host.
