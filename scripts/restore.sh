#!/usr/bin/env bash
set -euo pipefail

# Usage: ./scripts/restore.sh backup/YYYYmmdd-HHMMSS
if [ $# -ne 1 ]; then
  echo "Usage: $0 backup/YYYYmmdd-HHMMSS" >&2
  exit 1
fi

BACKUP_DIR="$1"
DB_DUMP="${BACKUP_DIR}/db.sql"
UPLOADS_SRC="${BACKUP_DIR}/uploads"

if [ ! -f "${DB_DUMP}" ]; then
  echo "Database dump not found: ${DB_DUMP}" >&2
  exit 1
fi

echo "Starting containers..."
docker compose up -d

echo "Importing database from ${DB_DUMP}"
# Use single quotes so host shell doesn't expand MYSQL_*; let the container handle it.
docker compose exec -T db sh -c 'mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' < "${DB_DUMP}"

if [ -d "${UPLOADS_SRC}" ]; then
  echo "Restoring uploads from ${UPLOADS_SRC}"
  mkdir -p wp-content/uploads
  cp -a "${UPLOADS_SRC}/." wp-content/uploads/
else
  echo "Uploads directory not found at ${UPLOADS_SRC}; skipping uploads restore"
fi

echo "Restore complete."
