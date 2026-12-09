#!/bin/sh
set -e

composer install --no-interaction

# First run: create the app's own .env (holds APP_KEY). DB and rate settings
# come from docker-compose's env_file and take precedence over this file.
if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --force
fi

# The db service is already healthy (depends_on), so migrating here removes the
# "ran migrate before composer finished" race on the first start.
php artisan migrate --force

# --no-reload lets PHP_CLI_SERVER_WORKERS take effect (env comes from compose anyway).
exec php artisan serve --host=0.0.0.0 --port=8000 --no-reload
