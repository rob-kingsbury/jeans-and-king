---
project: jeans-and-king
session: 1
last_updated: 2026-05-12
continue_with: "Port _design-package React components to PHP includes. Create Google Cloud service account and seed real tour data."
blockers: "Domain jeansandking.com not yet purchased. Google service account not yet created."
---

# Jeans & King — Handoff

## Status

Phase 0 complete. Scaffold initialized. Tour-dates plumbing in place but not yet wired to a real Google Sheet.

## What was done this session

- Extracted design package from `Jeans & King.zip` (zip archived to `c:/xampp/htdocs/.deliveries/jeans-and-king/`).
- Created project structure: `includes/`, `css/`, `js/`, `img/`, `data/`, `lib/`, `bin/`.
- Staged design assets to `img/` and CSS to `css/`.
- Built tour-dates pipeline:
  - `data/tour-dates.json` — seeded with sample data from design prototype.
  - `lib/google-jwt.php` — hand-rolled JWT signer (no Composer).
  - `bin/sync-tour-dates.php` — CLI script: pulls Sheet rows → writes JSON.
  - `includes/tour-section.php` — reads JSON, renders Featured + Accordion.
- Wrote `index.php` shell with section include placeholders (visual port from React → PHP is pending).
- Initialized `.claude/` scaffold: secrets-blocker + pii-blocker hooks active.
- Created GitHub repo `rob-kingsbury/jeans-and-king` (private).

## Open issues

- Section includes are placeholder shells. Visual conversion from `_design-package/components/*.jsx` to PHP partials is the main Phase 1 work.
- React prototype loads from CDN (`unpkg.com/react@18`) — for production, replace with vanilla JS interactions in `js/site.js`.
- Google service account does not exist yet. See README → "Tour dates setup".
- Domain not purchased. WHC DNS not configured.

## Continue with

1. Port `_design-package/components/Hero.jsx` → `includes/hero.php` and so on for each section.
2. Vendor fonts (Patua One, IM Fell English SC, Special Elite, Libre Caslon Text) or use Google Fonts link.
3. Create Google Cloud project + service account; place key at `lib/service-account.json` (gitignored); share private sheet with service-account email.
4. Run `php bin/sync-tour-dates.php` to populate `data/tour-dates.json` from the real sheet.
5. Decide cron schedule on WHC (suggest hourly) or keep sync manual.

## Local environment

- Project root: `c:\xampp\htdocs\jeans-and-king`
- Local URL: http://localhost/jeans-and-king/
- Credentials: `c:/xampp/htdocs/.credentials/whc-hosting.md`
- Design reference: `_design-package/` (gitignored)
