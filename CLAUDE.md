@.claude/context.md
@HANDOFF.md

# Jeans & King — project rules

## Stack
Plain HTML/CSS/JS + PHP. No framework, no build step. Tour-dates pipeline uses raw PHP (curl + openssl) — no Composer.

## Local dev
XAMPP. http://localhost/jeans-and-king/

## Structure
- `index.php` — entrypoint, includes section partials.
- `includes/*.php` — section partials (one per page section).
- `css/site.css` + `css/colors_and_type.css` — site styles (ported from design package).
- `js/site.js` — front-end JS (vanilla, no React).
- `data/tour-dates.json` — cached tour data read by `includes/tour-section.php`.
- `bin/sync-tour-dates.php` — CLI: pulls Google Sheet → writes tour-dates.json.
- `lib/google-jwt.php` — hand-rolled service-account JWT auth (no Composer).
- `config.php` — local config (gitignored). Copy from `config.example.php`.
- `_design-package/` — React reference prototype (gitignored). Source of truth for visual design; convert sections to PHP includes.

## Conventions
- Escape all dynamic output with `htmlspecialchars()`.
- Tour-dates JSON schema is documented in `config.example.php` (header row of the Google Sheet).
- Never commit `lib/service-account.json`, `config.php`, or any `*.zip`.
- Original deliveries archived to `c:/xampp/htdocs/.deliveries/jeans-and-king/`.

## Deploy (WHC)
- Upload via SFTP to the public_html for jeansandking.com.
- Do NOT upload: `_design-package/`, `.claude/`, `bin/`, `lib/service-account.json` (unless cron will run there).
- If running sync on WHC via cron: upload `bin/`, `lib/`, and `config.php` outside public_html or protect via `.htaccess`.

## Credentials
`c:/xampp/htdocs/.credentials/whc-hosting.md`
