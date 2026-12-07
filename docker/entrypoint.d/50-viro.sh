#!/bin/sh
# Runs on container start (serversideup entrypoint.d). Only the "web" role prepares the app.
set -e
cd /var/www/html
[ "${VIRO_ROLE:-web}" = "web" ] || exit 0

php artisan storage:link --force >/dev/null 2>&1 || true
php artisan migrate --force

# First boot: seed roles, admin and the draft launch content (photos ship in database/seed-media)
if [ "$(php artisan tinker --execute='echo \App\Models\Page::count();' 2>/dev/null | tail -n1)" = "0" ]; then
  echo "[viro] empty database — seeding launch content"
  php artisan db:seed --force
fi

# Make sure the admin account from the environment exists and can log in
if [ -n "${ADMIN_EMAIL}" ] && [ -n "${ADMIN_PASSWORD}" ]; then
  php artisan viro:admin "${ADMIN_EMAIL}" "${ADMIN_PASSWORD}" || true
fi

# Photos from viroliving.com (once; needs outbound internet)
php artisan viro:import-viroliving --if-empty || true

# Jia Curated 2026 photos for the ViroFab page (Google Drive; needs outbound internet)
php artisan viro:import-virofab --if-empty || true

php artisan filament:assets >/dev/null 2>&1 || true
php artisan optimize
php artisan filament:optimize >/dev/null 2>&1 || true
