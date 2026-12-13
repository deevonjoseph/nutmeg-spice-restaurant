# Production image for Nutmeg & Spice.
#
# A small PHP 8.5 CLI image with the extensions Laravel and MySQL need, plus
# Composer, then the application itself. No Node build is required: the layout
# loads Bootstrap and jQuery from the site's own public/vendor folder and uses
# the hand-written public/css/app.css and public/js/app.js, all committed to the
# repo, so the container only needs PHP. The lock file resolves against PHP 8.4+.
FROM php:8.5-cli

# pdo_mysql drives the database; mbstring, bcmath and zip are used by Laravel
# and Composer. libonig/libzip are their build dependencies and unzip lets
# Composer unpack dist archives.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        unzip libonig-dev libzip-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring bcmath zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Install the locked PHP dependencies without dev packages.
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist \
        --optimize-autoloader --no-scripts

# Copy the application and regenerate the autoloader now that it is all here.
COPY . .
RUN composer dump-autoload --optimize --no-interaction

ENV PORT=8080
EXPOSE 8080

# The built-in server is single-process by default, so a health check and a
# visitor at the same moment can queue behind each other. A few workers fixes
# that on the small box this is deployed to.
ENV PHP_CLI_SERVER_WORKERS=4

# On boot: wait for MySQL, migrate, seed the demo data (the seeders are
# idempotent, so re-running is safe), then serve. The host injects $PORT
# (Railway and Render both do).
CMD ["sh", "-c", "set -e; \
  n=0; until php artisan migrate --force; do \
    n=$((n + 1)); \
    if [ \"$n\" -ge 20 ]; then echo 'database not reachable after 20 tries'; exit 1; fi; \
    echo 'waiting for the database...'; sleep 3; \
  done; \
  php artisan db:seed --force; \
  php artisan serve --host=0.0.0.0 --port=${PORT:-8080} --no-reload"]
