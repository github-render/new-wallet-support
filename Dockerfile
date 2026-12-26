# Runtime image for the site. public_html already holds the built shells
# (guest.html / user.html / admin.html) and images, so there is no frontend
# build stage here — PHP serves the document root as-is.
FROM php:8.4-cli-alpine

# The app queries MySQL through Eloquent; the extensions it otherwise needs
# (mbstring, curl, dom, json, openssl) ship with the official image.
RUN docker-php-ext-install pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-dev --no-progress

COPY server/ server/
COPY public_html/ public_html/
COPY router.php router.php

# php -S ignores .htaccess, so router.php repeats its one rule: serve a real
# file if the request maps to one, hand everything else to index.php.
#
# The app boots without a database on purpose. Set DB_HOST/DB_NAME/DB_USER/
# DB_PASS (and DB_ENV=production) to connect one; until then pages still render
# and the failed connection is logged instead of fataling.
#
# .env is deliberately not baked into the image (it holds credentials), so pass
# the visible site settings per container: NODE_NAME, NODE_DOMAIN,
# CONTACT_EMAIL, NODE_DESCRIPTION.
ENV DB_ENV=production

EXPOSE 8888

HEALTHCHECK --interval=30s --timeout=3s --start-period=10s --retries=3 \
    CMD wget -q -O /dev/null http://127.0.0.1:8888/robots.txt || exit 1

CMD ["php", "-d", "log_errors=1", "-d", "error_log=/proc/self/fd/2", "-S", "0.0.0.0:8888", "-t", "public_html", "router.php"]
