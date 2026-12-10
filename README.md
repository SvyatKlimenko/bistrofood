# bistrofood

Restaurant website with a cart, user accounts and an admin panel, written in plain PHP 8 (PDO, own router, no framework). Front end: SCSS + JS built with webpack/Gulp.

Features: menu and products from MySQL, registration and login (bcrypt), cart and orders, admin pages to edit content blocks, products and orders.

## Run locally or on a server

Requirements: Docker with Compose.

```bash
cp .env.example .env      # set DB passwords and the admin login
./scripts/setup.sh        # builds the app image, starts MariaDB with demo data, sets the admin password
```

Open http://localhost:8080 (or `APP_PORT`). Admin panel: sign in with `ADMIN_EMAIL` / `ADMIN_PASSWORD` from `.env`, then go to `/admin/dashboard`.

- `seed/database.sql` is demo content (menu, products, sample orders) with placeholder users; it is imported on the first start. Reset: `docker compose down -v && ./scripts/setup.sh`.
- Settings come from environment variables (`configs/constants.php`), nothing secret is stored in the code.
- `APP_DEBUG=1` shows PHP errors; keep it `0` on a server and put an HTTPS reverse proxy in front of `APP_PORT`.

## Front-end development

```bash
npm install
npx webpack --mode=development --watch
```
