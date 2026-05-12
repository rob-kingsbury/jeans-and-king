# Jeans & King

Static band website for [jeansandking.com](https://jeansandking.com) (domain pending). Plain HTML/CSS/JS + PHP, deploying to WHC shared hosting. Tour dates sync from a private Google Sheet.

## Local development

Requires XAMPP (PHP 8+).

1. Clone into `c:\xampp\htdocs\jeans-and-king`.
2. Start Apache from the XAMPP Control Panel.
3. Visit http://localhost/jeans-and-king/.

The site reads tour dates from `data/tour-dates.json` (seeded with sample data). The sync script is optional for local dev.

## Tour dates setup (Google Sheets)

The site reads from `data/tour-dates.json`. That file is refreshed by `bin/sync-tour-dates.php`, which pulls from a private Google Sheet using a service account.

### One-time setup

1. **Create a Google Cloud project** at https://console.cloud.google.com.
2. **Enable the Sheets API** for that project.
3. **Create a service account** (IAM & Admin → Service Accounts → Create). No roles needed.
4. **Create a JSON key** for the service account (Keys tab → Add Key → JSON). Download.
5. Save the JSON to `lib/service-account.json` in this project (gitignored).
6. **Create the tour sheet** in Google Sheets with this header row:

   | date       | venue                | loc          | doors      | age  | cover       | note          | tickets_url | map_url |
   |------------|----------------------|--------------|------------|------|-------------|---------------|-------------|---------|
   | 2026-03-14 | The Rainbow Bistro   | Ottawa, ON   | Doors 9 PM | 19+  | $15 at door | Album release | https://... | https://...|

   `date` must be `YYYY-MM-DD`. All other columns are free text.

7. **Share the sheet** with the service-account email (Viewer access). The email is in the JSON key file (`client_email`).
8. **Copy the Sheet ID** from the sheet URL (the long string between `/d/` and `/edit`).
9. Copy `config.example.php` → `config.php` and fill in `sheet_id`.

### Running the sync

Manual (local):

```
php bin/sync-tour-dates.php
```

This rewrites `data/tour-dates.json`. Commit the result, or rely on a server-side cron (see below).

### Cron on WHC (optional)

In cPanel → Cron Jobs, add (every hour):

```
0 * * * * /usr/local/bin/php /home/USER/public_html/bin/sync-tour-dates.php > /dev/null 2>&1
```

If running on WHC, you'll need `config.php` and `lib/service-account.json` deployed on the server. Place them outside `public_html` or protect with `.htaccess` deny rules.

### How Jeans updates dates

Just edit the shared Google Sheet. If cron is running on WHC, changes appear on the site within an hour. Otherwise someone runs `php bin/sync-tour-dates.php` locally and commits the resulting JSON.

## Deploy

WHC credentials live in `c:/xampp/htdocs/.credentials/whc-hosting.md` (outside this repo).

SFTP / cPanel File Manager upload everything **except**:

- `_design-package/`
- `.claude/`
- `bin/` and `lib/` (unless server-side cron will run there)
- `lib/service-account.json`
- `config.php`
- `*.zip`
- `node_modules/`, `vendor/`

The `.gitignore` already covers the local side.

## Structure

```
index.php                  ← entrypoint, includes section partials
includes/
  head.php
  nav.php
  hero.php
  about.php
  band.php
  tour-section.php         ← reads data/tour-dates.json
  watch.php
  epk.php
  contact.php
  footer.php
css/                       ← site styles (ported from _design-package)
js/site.js                 ← vanilla front-end JS
img/                       ← assets
data/tour-dates.json       ← cached tour data
lib/google-jwt.php         ← service-account JWT auth (no Composer)
bin/sync-tour-dates.php    ← CLI sync script
config.example.php         ← copy → config.php
_design-package/           ← React design reference (gitignored)
```

## Status

Phase 0 — scaffold complete. Phase 1: port React design components in `_design-package/components/` to PHP includes. See `HANDOFF.md`.
