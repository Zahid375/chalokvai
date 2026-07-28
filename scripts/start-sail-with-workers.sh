#!/usr/bin/env bash
set -euo pipefail

# Start Sail and spawn background workers for queue and scheduler.
# This is intended for local development only.

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

echo "Bringing Sail containers up..."
./vendor/bin/sail up -d

echo "Starting queue worker (background)..."
# Use nohup so the process detaches from this script. Logs go to storage/logs.
mkdir -p storage/logs
nohup ./vendor/bin/sail artisan queue:work --sleep=3 --tries=3 --timeout=60 > storage/logs/queue-worker.log 2>&1 &

echo "Starting scheduler worker (background)..."
nohup ./vendor/bin/sail artisan schedule:work > storage/logs/schedule-worker.log 2>&1 &

echo "Started workers. Tail logs with:"
echo "  tail -f storage/logs/queue-worker.log storage/logs/schedule-worker.log"

exit 0


