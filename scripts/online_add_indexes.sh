#!/usr/bin/env bash
set -euo pipefail

# Safe helper to create indexes on large tables.
# Usage:
#   ./scripts/online_add_indexes.sh bookings "idx_booking_driver_status_completed (driver_id, booking_status, completed_at)"
# This script will:
#  - Check information_schema for the index
#  - If missing, prefer to run pt-online-schema-change if available (safer for large tables)
#  - Otherwise attempt ALTER TABLE ... ALGORITHM=INPLACE (best-effort, may require downtime on some MySQL versions)

TABLE="$1"
INDEX_SPEC="$2"   # e.g. "idx_booking_driver_status_completed (driver_id, booking_status, completed_at)"

DB_NAME="${DB_NAME:-$(awk -F= '/DB_DATABASE/ {print $2}' .env | tr -d '\"' | tr -d \"'\" )}"
DB_USER="${DB_USER:-$(awk -F= '/DB_USERNAME/ {print $2}' .env | tr -d '\"' | tr -d \"'\" )}"
DB_PASS="${DB_PASS:-$(awk -F= '/DB_PASSWORD/ {print $2}' .env | tr -d '\"' | tr -d \"'\" )}"
DB_HOST="${DB_HOST:-localhost}"
DB_PORT="${DB_PORT:-3306}"

if [ -z "$TABLE" ] || [ -z "$INDEX_SPEC" ]; then
  echo "Usage: $0 <table> \"<index_name> (col1, col2, ...)\""
  exit 2
fi

INDEX_NAME="$(echo \"$INDEX_SPEC\" | awk '{print $1}')"
INDEX_COLS="$(echo \"$INDEX_SPEC\" | sed -n 's/^[^(]*(\\(.*\\))$/\\1/p' | tr -d ')(')"

echo \"DB: $DB_NAME host=$DB_HOST user=$DB_USER table=$TABLE index=$INDEX_NAME cols=$INDEX_COLS\"

check_index() {
  mysql -h\"$DB_HOST\" -P\"$DB_PORT\" -u\"$DB_USER\" -p\"$DB_PASS\" -N -s -e \\
    \"SELECT COUNT(1) FROM information_schema.statistics WHERE table_schema=\\\"$DB_NAME\\\" AND table_name=\\\"$TABLE\\\" AND index_name=\\\"$INDEX_NAME\\\";\" | awk '{print $1}'
}

exists=$(check_index) || exists=0
if [ \"$exists\" -gt 0 ]; then
  echo \"Index $INDEX_NAME already exists on $TABLE, nothing to do.\"
  exit 0
fi

if command -v pt-online-schema-change >/dev/null 2>&1; then
  echo \"pt-online-schema-change found. Running online schema change (read docs first). This may require DB credentials with sufficient privileges.\"
  ALTER=\"ADD INDEX \\`$INDEX_NAME\\` ($INDEX_COLS)\"
  # NOTE: user must ensure PT options and DSN are safe for production.
  pt-online-schema-change --alter \"$ALTER\" D=\"$DB_NAME\",t=\"$TABLE\" --execute
  exit $?
fi

echo \"pt-online-schema-change not found. Attempting ALTER TABLE with ALGORITHM=INPLACE (may block on some MySQL setups).\"\n
SQL=\"ALTER TABLE \\`$TABLE\\` ADD INDEX \\`$INDEX_NAME\\` ($INDEX_COLS) ALGORITHM=INPLACE, LOCK=NONE;\"
echo \"$SQL\"
mysql -h\"$DB_HOST\" -P\"$DB_PORT\" -u\"$DB_USER\" -p\"$DB_PASS\" -e \"$SQL\"

echo \"Done.\"


