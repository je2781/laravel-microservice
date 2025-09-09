#!/bin/sh

set -e

host="main_db"
port="5432"

until nc -z "$host" "$port"; do
  echo "Waiting for Postgres at $host:$port..."
  sleep 2
done

echo "Postgres is up! Running migrations"
php artisan migrate:fresh

# echo "Running seeders..."
# php artisan db:seed

echo "Starting services..."
service php8.2-fpm start
nginx -g "daemon off;" 

# echo "Cleaning up stale Supervisor socket..."
# rm -f /run/supervisord.sock

# echo "Starting supervisord..."
# exec /usr/bin/supervisord -c /etc/supervisord.conf

