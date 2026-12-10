#!/usr/bin/env bash
# Build and start the app, then set the admin login from .env. Safe to re-run.
set -euo pipefail
export MSYS_NO_PATHCONV=1  # Git Bash on Windows: keep container paths as-is
cd "$(dirname "$0")/.."
[ -f .env ] || { echo "Create .env from .env.example first"; exit 1; }
set -a; . ./.env; set +a

docker compose up -d --build
HASH=$(docker compose exec -T -e P="$ADMIN_PASSWORD" app php -r 'echo password_hash(getenv("P"), PASSWORD_BCRYPT);')
docker compose exec -T db mariadb -u"$DB_USER" -p"$DB_PASSWORD" "$DB_NAME" \
  -e "UPDATE users SET email='${ADMIN_EMAIL}', password='${HASH}' WHERE is_admin=1 ORDER BY id LIMIT 1;"
echo "Done: http://localhost:${APP_PORT:-8080}  (admin login: $ADMIN_EMAIL)"
