# Bistro Food (PHP)

A restaurant website with an online menu, cart, customer accounts and an admin panel, written in plain PHP 8.3 without a framework: own router, PDO data layer and server-rendered templates.

## Features

- Menu and products loaded from MySQL/MariaDB, with optional add-ons (sauces, sides) per dish
- Cart stored in a cookie, validated on the server; checkout creates an order and charges the account balance
- Registration and sign-in with bcrypt password hashes; new accounts get $500 of demo credit to try checkout
- Table booking and newsletter sign-up are stored in the database; staff see and confirm bookings in the dashboard (no emails are sent in the demo)
- Customer area with balance and order history, each order as a receipt
- Staff dashboard: revenue and a 14-day sales chart, best sellers, a kitchen board with order statuses, latest orders with their items, upcoming bookings, the menu (create, edit, delete with confirmation, photo upload with preview), a header-menu editor and an editor for every text on the home page
- Runs locally or on a server with one Docker Compose command, also from a sub-folder behind a reverse proxy

## Tech stack

PHP 8.3 (PDO, no framework) · MariaDB 11 · Apache · Bootstrap 5 · SCSS and JavaScript built with Gulp and webpack · Docker Compose

## What I built

Everything in `app/`, `configs/`, `views/` and `src/`: routing, the data layer, cart and order logic, authentication, the admin panel, the templates and the styles. Bootstrap is used for the grid and components.

## Run locally

Requirements: Docker with Compose.

```bash
cp .env.example .env      # set the database passwords and the admin login
./scripts/setup.sh        # builds the image, starts MariaDB with demo data, sets the admin password
```

Open http://localhost:8080 (or `APP_PORT`). Admin panel: sign in with `ADMIN_EMAIL` / `ADMIN_PASSWORD` from `.env`, then open `/admin`.

- `seed/database.sql` holds demo content (menu, products, sample orders) with placeholder users. It is imported on the first start. Start over with `docker compose down -v && ./scripts/setup.sh`.
- Settings come from environment variables (see `.env.example`); nothing secret is stored in the code.
- On a server, put an HTTPS reverse proxy in front of `APP_PORT`. To serve the app from a sub-folder, set `APP_URL`, for example `APP_URL=https://example.com/bistrofood`, and let the proxy strip that prefix.
- `APP_DEBUG=1` shows error details; keep it `0` on a server.

## Project structure

```
index.php              front controller: session, routing, error handling
configs/               constants, database connection, routes
app/                   data access, helpers, session, form handlers (cart, orders, auth, admin)
views/                 page templates and partials
src/                   SCSS and JavaScript sources
assets/                compiled CSS/JS, fonts, images, uploaded product images
seed/database.sql      demo database
scripts/setup.sh       one-command setup
```

## Front-end development

```bash
npm ci
npm run watch    # rebuilds CSS and JS on change
npm run build    # production build into assets/ (commit the result; CI checks it is current)
```

## Code quality

- PHP logic follows PSR-12, checked with PHP-CS-Fixer (`php-cs-fixer fix --dry-run`).
- GitHub Actions run on pushes and pull requests: PHP syntax check, style check, a Docker smoke test (pages, headers) and a check that the compiled assets match the sources.

## Design and kitchen pass (December 2026)

- **Kitchen board** at `/admin/orders`: every order has a status (new, preparing, ready, completed, cancelled), with tabs and counts per status and a one-click button that moves the order to the next step. Customers see the same status in their order history.
- **Staff dashboard with real numbers**: revenue for the last 7 days with the change against the week before, open orders, upcoming bookings, newsletter size, a 14-day sales chart and the five best sellers of the month.
- **Demo activity relative to today**: `seed/demo-activity.sql` adds fictional guests (example.com, they cannot sign in), 31 orders over the last two weeks, bookings for the coming days and newsletter sign-ups, so the dashboard never looks empty or stale. It runs once per database.
- **Public site**: a row of four features under the hero, menu filter tabs (Steaks, Burgers, Desserts) with category labels on the dishes, a new dining-room photo for “Who we are”, clearer slider bullets and a soft zoom on gallery photos. Thin black borders were trimmed from the gallery and hero photos.
- Menu categories and order statuses come from `seed/migrations/002_order_status_and_categories.sql`, which is safe to run more than once.

## Finishing pass (December 2026)

- **Staff dashboard and customer account** rebuilt in the site's style: one shared shell with a sticky top bar, key-number cards, readable tables that turn into cards on phones, status badges and toast notifications. The old “Bistro Cafe” logo and the Bootstrap admin look are gone.
- **Bookings and newsletter work end to end**: validated on the server (date within six months, opening hours, 1–20 guests), saved in new `reservations` and `subscribers` tables and listed in `/admin/reservations`, where staff confirm or cancel a booking. Tables come from `seed/migrations/`, which `scripts/setup.sh` applies on every run.
- **Site texts editor**: every content block now has an editor. Text values get a field each; image paths and other technical values stay untouched, so the block keeps its structure.
- Delete actions ask for confirmation (CSP-safe, no inline handlers). The photo field shows a preview and can be cleared.
- Footer links to the source code and the portfolio instead of placeholder social icons; seed comments translated to English; phone and link patterns fixed for current browsers (`v`-flag regex).

## Redesign (December 2026)

The public site got a new look: a light cream layout with olive and tomato accents,
serif headings (Playfair Display) and Lato for text, in place of the old dark wood theme.

- New header with inline navigation, a cart button that shows the item count, and a mobile menu.
- Split hero slider with "Order online" and "Book a table" actions.
- Menu as a grid of dish cards with an "Add to order" button that opens the existing order modal.
- Calmer about, chef, reviews (two cards per view on desktop), booking and gallery sections.
- The booking and newsletter forms have no back end, so they now validate in the browser
  and say that nothing is sent, instead of reloading the page.
- Cart, sign-in, registration and the order modal use the same palette.
- New photos for the menu, hero, chef section and gallery, generated with Nano Banana 3 (Gemini) for this demo. The restaurant, address, phone (555) and reviews are fictional.
- Real English copy instead of lorem ipsum; prices shown as `$0.00` everywhere.

## What was improved (December 2026)

The project was first written in 2023 as a learning project. In December 2026 it was reviewed and hardened:

- **Security:** prepared statements for every query; a CSRF token on every form; admin actions check the admin role; the cart cookie is validated (ids, quantities) before use; uploads are saved under random names after a MIME check, and PHP never runs from the uploads folder; all template output is escaped; the session id is renewed on sign-in and sign-out and the session cookie is `HttpOnly` and `SameSite=Lax`; direct access to `app/`, `configs/`, `views/`, `seed/` and dotfiles is blocked.
- **Bugs:** cart, checkout and admin forms work again (they depended on a token the forms never sent); product images from the demo data load; the admin product editor keeps the current image when no new file is chosen; unknown pages return a real 404 page, and errors show a generic 500 page instead of raw exception text.
- **QA pass (December 2026):** removing an extra from the cart removes the right line; ordering with an empty cart, a low balance or a sold-out dish shows a message instead of a 500; stock and balance are updated with conditional SQL so two orders cannot oversell; sign-out is a POST form; error messages on sign-in no longer reveal whether an email exists; one `h1` per page, page titles, meta description, canonical and Open Graph tags, `noindex` on cart, account and admin pages; security headers including a Content Security Policy; the slider has keyboard and screen reader support and respects reduced motion; fonts trimmed from 40 MB to 0.8 MB and images from 36 MB to about 2 MB.
- **Structure and Docker:** `APP_URL` lets the app run under a sub-path; uploads persist in a Docker volume; the Composer dependency that was only used for debugging was removed, so the image builds without network access to Packagist; PSR-12 formatting and CI were added.
