---
project: jeans-and-king
session: 2
last_updated: 2026-05-12
phase: "Phase 1 — visual + interactivity port complete"
continue_with: "Wire contact form endpoint. Set up Google service account for real tour data."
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

- All PHP section includes ported from React: `includes/nav.php`, `hero.php`, `about.php`, `band.php`, `tour-section.php`, `watch.php`, `epk.php`, `contact.php`, `footer.php`, `ticket-modal.php`.
- `css/site.css` + `css/colors_and_type.css` — full design system, asset paths corrected.
- `js/site.js` — complete interactivity: scroll reveals, scroll-spy, accordion, ticket modal, watch switcher, contact success state.
- Tour-dates pipeline: `data/tour-dates.json` (seeded sample data) ← `bin/sync-tour-dates.php` ← Google Sheets (service account not yet created).

## What is decided

- Stack: plain HTML/CSS/JS + PHP. No build step.
- Tour data: private Google Sheet → service account → JSON cache (refreshed via cron on WHC or manually).
- Google API auth: hand-rolled JWT in PHP (`lib/google-jwt.php`) — no Composer dependency.
- Contact form: needs endpoint (Formspree or `mail()` handler). Not yet wired.
- Branding context: rebrand of former "Stompers" project at `c:/xampp/htdocs/stompers-redesign/`.

## What is pending

- Contact form endpoint (Formspree or PHP mailer).
- Google Cloud project + service account; real tour data in sheet.
- Watch section: YouTube embed swap on click (currently image-only placeholder).
- EPK PDF download (no PDF exists yet).
- Purchase jeansandking.com; configure WHC DNS; deploy via SFTP.

## Recent sessions

### Session 2 (2026-05-12): Visual port + full interactivity
Ported all React components to PHP includes with correct CSS class names. Fixed CSS asset paths. Implemented full interactivity spec in `js/site.js` (scroll reveals, accordion, ticket modal, scroll-spy, hamburger, contact form).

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
