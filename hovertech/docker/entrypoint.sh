#!/usr/bin/env bash
set -e

if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ -z "${APP_KEY:-}" ] || ! grep -q '^APP_KEY=base64:' .env; then
    GENERATED_KEY="$(php artisan key:generate --show)"
    sed -i "s#^APP_KEY=.*#APP_KEY=${GENERATED_KEY}#" .env
    export APP_KEY="${GENERATED_KEY}"
fi

php -r '
$host = getenv("DB_HOST") ?: "mysql";
$port = getenv("DB_PORT") ?: "3306";
$db = getenv("DB_DATABASE") ?: "hovertech";
$user = getenv("DB_USERNAME") ?: "hovertech";
$pass = getenv("DB_PASSWORD") ?: "";
for ($i = 0; $i < 60; $i++) {
    try {
        new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass);
        exit(0);
    } catch (Throwable $e) {
        sleep(2);
    }
}
fwrite(STDERR, "Database connection timed out\n");
exit(1);
'

php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
