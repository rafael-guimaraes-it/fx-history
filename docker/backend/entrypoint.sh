#!/bin/sh
set -e

composer install --no-interaction

# First run: create the app's own .env (holds APP_KEY). DB and rate settings
# come from docker-compose's env_file and take precedence over this file.
if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --force
fi

exec php artisan serve --host=0.0.0.0 --port=8000
