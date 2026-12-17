#!/usr/bin/env bash
# Start (or create) a dedicated local MySQL/MariaDB instance for development.
# It listens on 127.0.0.1:3307 so it can run beside a system MySQL on 3306.
# The data directory is outside the repo, so it never gets committed.
set -euo pipefail

DATA_DIR="${KIPANYA_MYSQL_DATA:-/tmp/opencode/mysql-data}"
PORT="${KIPANYA_MYSQL_PORT:-3307}"
SOCKET="${KIPANYA_MYSQL_SOCKET:-/tmp/opencode/mysql.sock}"
DB_NAME="${KIPANYA_DB_NAME:-kipanya}"
DB_USER="${KIPANYA_DB_USER:-kipanya}"
DB_PASS="${KIPANYA_DB_PASSWORD:-KipanyaDB2026!}"

if [ ! -d "$DATA_DIR/mysql" ]; then
  echo "Initialising a fresh MariaDB data directory at $DATA_DIR ..."
  mkdir -p "$DATA_DIR"
  mariadb-install-db --datadir="$DATA_DIR" --auth-root-authentication-method=normal --skip-test-db --user="$(id -un)" >/dev/null
fi

if ! mysqladmin --socket="$SOCKET" -u root ping >/dev/null 2>&1; then
  echo "Starting MariaDB on 127.0.0.1:$PORT ..."
  setsid mysqld --user="$(id -un)" --datadir="$DATA_DIR" --port="$PORT" \
    --bind-address=127.0.0.1 --socket="$SOCKET" --pid-file=/tmp/opencode/mysql.pid \
    --log-error=/tmp/opencode/mysql-error.log >/dev/null 2>&1 </dev/null &
  for _ in $(seq 1 20); do
    mysqladmin --socket="$SOCKET" -u root ping >/dev/null 2>&1 && break
    sleep 0.5
  done
fi

mysql --socket="$SOCKET" -u root <<SQL
CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'%' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON \`$DB_NAME\`.* TO '$DB_USER'@'%';
FLUSH PRIVILEGES;
SQL

echo "MySQL ready: 127.0.0.1:$PORT  database=$DB_NAME  user=$DB_USER"
echo "Connect in DBeaver: host 127.0.0.1, port $PORT, user $DB_USER, password $DB_PASS"
