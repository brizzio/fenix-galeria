# wp-local (WSL2)

This project is meant to be run from WSL2 for better performance on Windows.

## Requirements
- Windows with WSL2 enabled
- Ubuntu installed in WSL2
- Docker Desktop running (WSL2 backend)

## Run
Open Ubuntu (WSL) and run:

`ash
cd ~/wp-local
docker compose up -d
`

Then open:
http://localhost:8080

## Stop
`ash
cd ~/wp-local
docker compose down
`

## Logs
`ash
cd ~/wp-local
docker compose logs -f wp
`

## Notes
- The MySQL data is stored in a Docker volume named wp-local_db_data.
- If you also run docker compose from Windows, stop it first to avoid port 8080 conflicts.
- wp-content/uploads is large and should not be committed to git (see .gitignore).


## Backup (DB + uploads)

Run from WSL:

`ash
cd ~/wp-local
./scripts/backup.sh
`

This creates ackup/YYYYmmdd-HHMMSS/ with:
- db.sql
- uploads/ (copy of wp-content/uploads)

### Restore on another machine

1) Start containers:

`ash
docker compose up -d
`

2) Import the database:

`ash
docker compose exec -T db sh -c 'mysql -u

## Restore (DB + uploads)

`ash
cd ~/wp-local
./scripts/restore.sh backup/YYYYmmdd-HHMMSS
`

This will:
- start containers
- import the database
- restore wp-content/uploads
