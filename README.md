# Tellglass website

Public site for Tellglass. Full fork of the Sting9 TanStack Start site, rebranded.

## Stack

- TanStack Start + React 19
- Vite + Tailwind CSS v4
- Paraglide i18n (`en`, `de`, `fr`)

## API

Client calls go through [`src/lib/api.ts`](src/lib/api.ts).

```bash
# optional local override
VITE_API_BASE_URL=http://localhost:8080 pnpm dev
```

Default production base: `https://api.tellglass.org`.

## Develop

```bash
pnpm install
pnpm dev
```

## Branding

- Product name: Tellglass
- Logo: `public/tellglass-logo.jpg`
- Domains (placeholders): `tellglass.org`, `api.tellglass.org`

## Attribution

Derived from the Sting9 Research Initiative site (CC BY-NC-SA 4.0).
