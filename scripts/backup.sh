#!/usr/bin/env bash
set -euo pipefail

# Create timestamped backup directory inside the repo
STAMP=$(date +"%Y%m%d-%H%M%S")
BACKUP_DIR="backup/${STAMP}"
mkdir -p "${BACKUP_DIR}"

# Dump database
# Uses MYSQL_* env vars from docker-compose.yml
if ! docker compose ps --services --status running | grep -q "^db$"; then
  echo "Database container is not running. Start it with: docker compose up -d" >&2
  exit 1
fi

echo "Dumping database to ${BACKUP_DIR}/db.sql"
# Use single quotes so host shell doesn't expand MYSQL_*; let the container handle it.
docker compose exec -T db sh -c 'mysqldump --no-tablespaces -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' > "${BACKUP_DIR}/db.sql"

# Copy uploads
UPLOADS_SRC="wp-content/uploads"
if [ -d "${UPLOADS_SRC}" ]; then
  echo "Copying uploads to ${BACKUP_DIR}/uploads"
  mkdir -p "${BACKUP_DIR}/uploads"
  cp -a "${UPLOADS_SRC}/." "${BACKUP_DIR}/uploads/"
else
  echo "No uploads directory found at ${UPLOADS_SRC}; skipping uploads copy"
fi

echo "Backup complete: ${BACKUP_DIR}"
