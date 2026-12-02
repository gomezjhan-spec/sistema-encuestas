#!/bin/sh
set -eu
attempt=0
until php /var/www/html/scripts/railway-init.php; do
  attempt=$((attempt+1))
  if [ "$attempt" -ge 12 ]; then exit 1; fi
  sleep 5
done
unset DB_BOOTSTRAP_PASS BOOTSTRAP_ADMIN BOOTSTRAP_VENTANILLA BOOTSTRAP_ENRUTADOR BOOTSTRAP_ENCUESTADOR BOOTSTRAP_CALIDAD
exec apache2-foreground
