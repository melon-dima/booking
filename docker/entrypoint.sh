#!/bin/sh
set -e

cd /var/www/html

if [ ! -f public/build/manifest.json ]; then
  echo "Vite manifest is missing. Installing frontend dependencies and building assets..."

  if [ ! -d node_modules ]; then
    npm install --no-audit --no-fund
  fi

  npm run build
fi

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
