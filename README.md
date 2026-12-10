# Bistro Food (PHP)

A restaurant website with an online menu, cart, customer accounts and an admin panel, written in plain PHP 8.3 without a framework: own router, PDO data layer and server-rendered templates.

## Features

- Menu and products loaded from MySQL/MariaDB, with optional add-ons (sauces, sides) per dish
- Cart stored in a cookie, validated on the server; checkout creates an order and charges the account balance
- Registration and sign-in with bcrypt password hashes
- Customer area with order history
- Admin panel: orders dashboard, products (create, edit, delete, image upload) and editable content blocks
- Runs locally or on a server with one Docker Compose command, also from a sub-folder behind a reverse proxy

The table booking and newsletter forms on the home page are front-end only: they are not connected to a back end.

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

Open http://localhost:8080 (or `APP_PORT`). Admin panel: sign in with `ADMIN_EMAIL` / `ADMIN_PASSWORD` from `.env`, then open `/admin/dashboard`.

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
npm install
npx webpack --mode=development --watch
```

## Code quality

- PHP logic follows PSR-12, checked with PHP-CS-Fixer (`php-cs-fixer fix --dry-run`).
- GitHub Actions run a PHP syntax check, the style check and a Docker smoke test on every push.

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
- Fixed a console error when no cart cookie exists yet.

## What was improved (December 2026)

The project was first written in 2023 as a learning project. In December 2026 it was reviewed and hardened:

- **Security:** prepared statements for every query; a CSRF token on every form; admin actions check the admin role; the cart cookie is validated (ids, quantities) before use; uploads are saved under random names after a MIME check, and PHP never runs from the uploads folder; all template output is escaped; the session id is renewed on sign-in and sign-out and the session cookie is `HttpOnly` and `SameSite=Lax`; direct access to `app/`, `configs/`, `views/`, `seed/` and dotfiles is blocked.
- **Bugs:** cart, checkout and admin forms work again (they depended on a token the forms never sent); product images from the demo data load; the admin product editor keeps the current image when no new file is chosen; unknown pages return a real 404 page, and errors show a generic 500 page instead of raw exception text.
- **Structure and Docker:** `APP_URL` lets the app run under a sub-path; uploads persist in a Docker volume; the Composer dependency that was only used for debugging was removed, so the image builds without network access to Packagist; PSR-12 formatting and CI were added.
