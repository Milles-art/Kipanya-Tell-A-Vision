#!/usr/bin/env bash
# Start the local Kipanya app: static site on 5180 + admin backend on 8010.
set -euo pipefail
cd "$(dirname "$0")"

if ! curl -s -o /dev/null "http://127.0.0.1:${ADMIN_PORT:-8010}/admin/login"; then
  echo "Starting admin backend on port ${ADMIN_PORT:-8010}..."
  (cd backend && php artisan serve --host=127.0.0.1 --port="${ADMIN_PORT:-8010}" >/tmp/kipanya-admin.log 2>&1 &)
  sleep 1
fi

# Runs the hourly YouTube sync registered in backend/routes/console.php.
if ! pgrep -f "[a]rtisan schedule:work" >/dev/null; then
  echo "Starting hourly YouTube sync scheduler..."
  (cd backend && setsid php artisan schedule:work >/tmp/kipanya-scheduler.log 2>&1 </dev/null &)
fi

exec node server.js
