#!/usr/bin/env bash
set -euo pipefail

if [ ! -f ".env" ]; then
  echo ".env not found. Copy .env.example to .env first."
  exit 1
fi

set -a
source .env
set +a

docker compose up -d db backend frontend gateway

echo "Waiting for WordPress container..."
sleep 15

if ! docker compose run --rm wpcli core is-installed >/dev/null 2>&1; then
  docker compose run --rm wpcli core install \
    --url="${APP_URL}/cms" \
    --title="${WP_SITE_TITLE}" \
    --admin_user="${WP_ADMIN_USER}" \
    --admin_password="${WP_ADMIN_PASSWORD}" \
    --admin_email="${WP_ADMIN_EMAIL}" \
    --skip-email
fi

docker compose run --rm wpcli plugin activate ixingon-headless-core || true
docker compose run --rm wpcli rewrite structure '/%postname%/' || true

echo "WordPress installation completed."
