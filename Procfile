web: sh -lc "\
  if [ -z \"$APP_KEY\" ]; then php artisan key:generate --ansi; fi && \
  php artisan storage:link || true && \
  php artisan migrate --force && \
  php artisan config:cache && \
  php artisan route:cache && \
  php -S 0.0.0.0:$PORT -t public public/index.php"

