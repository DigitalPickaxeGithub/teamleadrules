# Team Lead Josh's Guidelines for Retail Customers

A deadpan policy archive turning everyday store chaos into straight-faced directives, built on Laravel.

**Live app:** https://rules.joshmalik.com

## Overview

Floor observations get paired with solemn corporate wording - covering stray carts, abandoned cold goods, and mid-aisle detours. Under the humor sits a clean MVC codebase with Eloquent relations, role-gated admin tools, and lightweight browser reactivity.

## Features

- **Orientation carousel and paged grid:** Starts on a random slide with button and arrow-key navigation, plus an expandable card grid using `Load More Guidelines`.
- **Hidden photo notes:** Optional per-entry callouts toggle directly over uploaded evidence images.
- **Share and copy controls:** Uses the browser share sheet when available and falls back to clipboard copy.
- **Filament admin and bilingual schema:** Manages entries and tables through Filament, with nullable Spanish columns ready on the `rules` table.
- **Matomo event hooks:** Logs carousel `Next` and `Back` moves, share actions, and note toggles using padded `POLICY #00X` labels.
- **Compliance relation and clean URLs:** Connects accounts to entries via `rule_user` and binds readable `/rules/{id}` routes.

## Stack

- **Server:** PHP 8.4, Laravel 13, Filament, Breeze, MySQL (SQLite locally)
- **UI:** Blade, Tailwind, Alpine.js, Vite
- **Analytics:** Self-hosted Matomo
- **Environment:** Sail in Docker locally; Ubuntu, Apache, PHP-FPM, and Nginx Proxy Manager in production

## Running Locally

1. Clone the repo, then install PHP and Node packages and run `npm run build`.
2. Copy `.env.example` to `.env`, set database values, and generate an app key.
3. Migrate, seed, and link `storage/app/public`.
4. Copy `.env.sync.example` to `.env.sync.local` (ignored by Git) and run `scripts/sync-prod-to-dev.sh` to pull JSON exports and uploaded photos into local SQLite via SSH and `rsync`.
