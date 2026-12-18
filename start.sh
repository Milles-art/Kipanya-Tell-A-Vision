#!/usr/bin/env bash
# Start the Kipanya app: public site + admin panel + JSON API on one Laravel server.
set -euo pipefail
cd "$(dirname "$0")/backend"

# Runs the hourly YouTube sync registered in backend/routes/console.php.
if ! pgrep -f "[a]rtisan schedule:work" >/dev/null; then
  echo "Starting hourly YouTube sync scheduler..."
  (setsid php artisan schedule:work >/tmp/kipanya-scheduler.log 2>&1 </dev/null &)
fi

exec php artisan serve --host=0.0.0.0 --port="${PORT:-5180}"
