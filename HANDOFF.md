---
project: jeans-and-king
session: 2
last_updated: 2026-05-12
continue_with: "Wire contact form to real endpoint (Formspree or PHP mailer). Create Google Cloud service account and seed real tour data."
blockers: "Domain jeansandking.com not yet purchased. Google service account not yet created."
---

# Jeans & King — Handoff

## Status

Phase 1 complete. All React components ported to PHP includes. Full design + interactivity spec implemented. Site renders correctly at http://localhost/jeans-and-king/.

## What was done this session

- Fixed CSS rendering: corrected asset paths (`assets/` → `../img/`) and mismatched class names across all includes.
- Ported all React components to PHP: nav, hero, about, band, tour, watch, epk, contact, footer — correct CSS class names, full markup structure.
- Implemented complete interactivity spec: hero entrance animations, scroll reveals (IntersectionObserver), nav scroll-spy, hamburger overlay + Escape key, tour accordion (single-open, div-based), ticket modal, watch thumbnail switcher, contact form success state.
- Added `includes/ticket-modal.php`; wired ticket data via `data-*` attributes on tour show buttons.
- Rewrote `js/site.js` from placeholder to full 250-line implementation.

## Open issues

- Contact form submits locally but not wired to an endpoint. TODO: wire to Formspree or a PHP mailer script.
- Google service account does not exist yet. See README → "Tour dates setup".
- Domain not purchased. WHC DNS not configured.
- Watch section "Get tickets" / video player is placeholder (currently swaps thumbnail image). TODO: swap in YouTube embed on click.
- EPK "Download EPK (PDF)" button links to `#` — no PDF exists yet.

## Continue with

1. Wire contact form: `POST` to Formspree (free tier) or add `includes/contact-handler.php` with `mail()`.
2. Create Google Cloud project + service account; place key at `lib/service-account.json` (gitignored); share sheet with service account email.
3. Run `php bin/sync-tour-dates.php` to populate real tour data.
4. Replace watch frame placeholder click with YouTube `<iframe>` embed swap.
5. Purchase jeansandking.com; configure WHC DNS; SFTP deploy (exclude `_design-package/`, `.claude/`, `bin/`).

## Local environment

- Project root: `c:\xampp\htdocs\jeans-and-king`
- Local URL: http://localhost/jeans-and-king/
- Credentials: `c:/xampp/htdocs/.credentials/whc-hosting.md`
- Design reference: `_design-package/` (gitignored)
