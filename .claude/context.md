---
project: jeans-and-king
session: 1
last_updated: 2026-05-12
phase: "Phase 0 — scaffold"
continue_with: "Convert React design prototype in _design-package/ to PHP includes; wire up Google Sheets tour-dates sync."
blockers: "Domain jeansandking.com not yet purchased. Google service account not yet created."

tech:
  product_name: "Jeans & King"
  stack: "Plain HTML/CSS/JS + PHP (no framework). Static-first; PHP only for tour-dates JSON read + sync script."
  hosting: "WHC (Web Hosting Canada) shared hosting — credentials in c:/xampp/htdocs/.credentials/whc-hosting.md"
  domain: "jeansandking.com (not yet purchased)"
  data_source: "Private Google Sheet via service account (JWT auth, no Composer required)"
  local_dev: "XAMPP — http://localhost/jeans-and-king/"

commands:
  start: "XAMPP Control Panel — start Apache; visit http://localhost/jeans-and-king/"
  sync_tour: "php bin/sync-tour-dates.php"
---

# Jeans & King — Project State

## What exists

- `_design-package/` — React-via-CDN design prototype from designer (index.html + components/*.jsx + styles.css + assets/). Reference only, gitignored.
- `Jeans & King.zip` — original delivery, gitignored.
- `.claude/` scaffold with secrets/PII blockers.
- Project scaffold: `index.php`, `includes/`, `css/`, `js/`, `img/`, `data/`, `lib/`, `bin/`.
- Tour-dates pipeline: `data/tour-dates.json` (cache) ← `bin/sync-tour-dates.php` (Sheets API) ← cron or manual.

## What is decided

- Stack: plain HTML/CSS/JS + PHP. No build step.
- Tour data: private Google Sheet → service account → JSON cache committed to repo (or refreshed via cron on WHC).
- Google API auth: hand-rolled JWT in PHP (`lib/google-jwt.php`) — no Composer dependency.
- Repo: GitHub (public OK per user; PII blocker hook is the safety net).
- Branding context: rebrand of former "Stompers" project at `c:/xampp/htdocs/stompers-redesign/`.

## What is pending

- Convert React components in `_design-package/components/` to PHP includes in `includes/`.
- Port `_design-package/styles.css` + `colors_and_type.css` to `css/site.css`.
- Move design assets from `_design-package/assets/` to `img/`.
- Create Google Cloud project, service account, share sheet with service account email.
- Populate `data/tour-dates.json` schema and seed real data.
- Purchase jeansandking.com and configure WHC DNS.
- Create GitHub repo (`gh repo create`).

## Recent sessions

### Session 0 (2026-05-12): Project scaffold
Extracted design package, created project structure (PHP includes, tour-dates pipeline plumbing, config.example), wrote README + setup docs. Initialized .claude/ scaffold.

## Reference

| File | Purpose |
|------|---------|
| `CLAUDE.md` | Project rules and build context |
| `HANDOFF.md` | Current state and next steps |
| `README.md` | Setup, local dev, sync, deploy |
| `.claude/rules/development-workflow.md` | Git, commit, PR workflow |
| `_design-package/` | React design reference (gitignored) |
| `c:/xampp/htdocs/.credentials/whc-hosting.md` | WHC hosting login |
