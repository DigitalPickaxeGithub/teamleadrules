# Team Lead Josh's Guidelines for Retail Customers

An official compliance handbook and field-evidence archive for everyday retail chaos—written in deadpan standard operating procedure (SOP) prose and built as a full-stack Laravel portfolio application.

**Live Site:** [https://rules.joshmalik.com](https://rules.joshmalik.com)

## About the Project

**Team Lead Josh's Guidelines for Retail Customers** pairs real floor observations with straight-faced corporate policy language—turning abandoned perishables, impulse-buy detours, and rogue shopping carts into solemn customer directives.

Beyond the satire, the application demonstrates clean Laravel MVC architecture, Eloquent relationships, user authentication, and lightweight reactive UI components.

## Key Features (v0.1)

* **Interactive Orientation Carousel & Policy Directory:** Built with Alpine.js featuring random starting slides, keyboard arrow navigation, quick-jump policy pills (`POLICY #001`–`#007`), and a full policy directory grid.
* **Tap-to-Reveal Field Notes (Easter Eggs):** Per-rule hidden annotations (`QA Calibration Note`, `Insider Tip`, `Log History`) toggled on demand over field evidence photos.
* **Shopper Compliance Tracking:** Authenticated users can log or revoke compliance on individual rules via a many-to-many (`rule_user`) Eloquent relationship.
* **Clean Permalinks:** Human-readable policy URLs (`/rules/7`) powered by custom Laravel Route Model Binding (`{rule:rule_number}`).

## Tech Stack

* **Backend:** PHP 8.4, Laravel 13, MySQL 8.0
* **Frontend:** Blade Components, Tailwind CSS, Alpine.js, Vite
* **Authentication:** Laravel Breeze (Blade stack)
* **Local Dev:** Laravel Sail (Docker)
* **Production Hosting:** Linux VPS (Ubuntu 22.04), Apache2 + PHP 8.4 FPM behind Nginx Proxy Manager (SSL)

## Local Setup

1. Clone the repository and install dependencies:
   ```bash
   composer install
   npm install && npm run build
   ```
2. Copy `.env.example` to `.env`, configure database credentials, and generate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Run migrations, seed the initial rules, and link public storage:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
4. Place field evidence photos (`rule-001.jpg` through `rule-007.jpg`) inside `storage/app/public/rules/`.
