#!/usr/bin/env bash
# Build and start the app, then set the admin login from .env. Safe to re-run.
set -euo pipefail
export MSYS_NO_PATHCONV=1  # Git Bash on Windows: keep container paths as-is
cd "$(dirname "$0")/.."
[ -f .env ] || { echo "Create .env from .env.example first"; exit 1; }
set -a; . ./.env; set +a

if [ -z "${ADMIN_PASSWORD:-}" ] || { [ "$ADMIN_PASSWORD" = "change-me" ] && [ -z "${CI:-}" ]; }; then
  echo "Set ADMIN_PASSWORD in .env to your own password first"; exit 1
fi

docker compose up -d --build
for migration in seed/migrations/*.sql; do
  docker compose exec -T db mariadb -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" < "$migration"
done
# Recent demo activity (orders, bookings, sign-ups), once per database.
if [ "$(docker compose exec -T db mariadb -N -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" -e "SELECT COUNT(*) FROM users WHERE email='maya.chen@example.com'")" = "0" ]; then
  docker compose exec -T db mariadb -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" < seed/demo-activity.sql
fi
HASH=$(docker compose exec -T -e P="$ADMIN_PASSWORD" app php -r 'echo password_hash(getenv("P"), PASSWORD_BCRYPT);')
docker compose exec -T db mariadb -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" \
  -e "UPDATE users SET email='${ADMIN_EMAIL}', password='${HASH}' WHERE is_admin=1 ORDER BY id LIMIT 1;"
echo "Done: ${APP_URL:-http://localhost:${APP_PORT:-8080}}  (admin login: $ADMIN_EMAIL)"
