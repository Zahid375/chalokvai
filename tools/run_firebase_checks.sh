#!/usr/bin/env bash
set -e
echo "---- .env relevant entries ----"
grep -E '^FIREBASE_CREDENTIALS=|^FIREBASE_PROJECT_ID=|^GOOGLE_APPLICATION_CREDENTIALS=|^FIREBASE_VAPID_KEY=|^FIREBASE_VAPID_PRIVATE=' .env || true

CRED=$(grep '^FIREBASE_CREDENTIALS=' .env | head -n1 | sed 's/^FIREBASE_CREDENTIALS=//' | sed "s/^['\"]//; s/['\"]$//")
if [ -z "$CRED" ]; then
  CRED=$(grep '^GOOGLE_APPLICATION_CREDENTIALS=' .env | head -n1 | sed 's/^GOOGLE_APPLICATION_CREDENTIALS=//' | sed "s/^['\"]//; s/['\"]$//")
fi

if [ -z "$CRED" ]; then
  echo "No credentials path found in .env"
else
  echo "Credentials path: $CRED"
  if [ -f "$CRED" ]; then
    echo "-> file exists; permissions:"
    ls -l "$CRED"
    echo "-> project_id inside JSON:"
    php -r "echo json_decode(file_get_contents('$CRED'), true)['project_id'] ?? '(none)'; echo PHP_EOL;"
  else
    echo "-> File not found at path: $CRED"
  fi
fi

echo "---- FIREBASE_PROJECT_ID in .env ----"
grep '^FIREBASE_PROJECT_ID=' .env || echo "(not set)"

echo
echo "---- Running tools/send_test_push.php ----"
php /var/www/html/tools/send_test_push.php || true

