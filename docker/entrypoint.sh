#!/bin/sh
set -e

# ---- 1. Tunggu database siap ----
echo "[entrypoint] menunggu database ${DB_HOST:-mysql}:${DB_PORT:-3306}..."
until php -r '
    try {
        new PDO(
            sprintf("mysql:host=%s;port=%s", getenv("DB_HOST") ?: "mysql", getenv("DB_PORT") ?: "3306"),
            getenv("DB_USERNAME") ?: "root",
            getenv("DB_PASSWORD") ?: ""
        );
    } catch (Throwable $e) {
        exit(1);
    }
' >/dev/null 2>&1; do
    sleep 2
done
echo "[entrypoint] database siap."

# ---- 2. APP_KEY wajib di production; generate ephemeral untuk lokal ----
if [ -z "$APP_KEY" ]; then
    if [ "$APP_ENV" = "production" ]; then
        echo "[entrypoint] FATAL: APP_KEY wajib diisi di production." >&2
        exit 1
    fi
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
    echo "[entrypoint] APP_KEY ephemeral dibuat (lokal/demo saja)."
fi

# ---- 3. Migrasi / seed (opsional via env) ----
if [ "$RUN_SEED" = "true" ]; then
    echo "[entrypoint] migrate:fresh --seed (demo data di-reset)..."
    php artisan migrate:fresh --seed --force
elif [ "$RUN_MIGRATIONS" = "true" ]; then
    echo "[entrypoint] migrate --force..."
    php artisan migrate --force
fi

# ---- 4. Cache konfigurasi/route/view/event ----
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

echo "[entrypoint] siap, menjalankan supervisor..."
exec "$@"
