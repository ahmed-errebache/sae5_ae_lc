# syntax=docker/dockerfile:1
FROM php:8.5-fpm-alpine AS base
RUN apk add --no-cache icu-libs libpq \
 && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS icu-dev postgresql-dev \
 && docker-php-ext-install -j$(nproc) intl pdo_pgsql \
 && apk del .build-deps
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN echo 'date.timezone = Europe/Paris' > "$PHP_INI_DIR/conf.d/zz-timezone.ini"
WORKDIR /var/www/app

# Dev : code monté en volume, var/ dans un volume Docker.
# php-fpm tourne en root (dev uniquement) pour partager var/ avec les commandes console.
# Les dépendances sont installées par le service oneshot composer (compose.override.yaml).
FROM base AS dev
RUN printf '[www]\nuser = root\ngroup = root\n' > /usr/local/etc/php-fpm.d/zz-dev.conf
CMD ["php-fpm", "-R"]

# Dépendances seules (couche mise en cache)
FROM base AS vendor
COPY app/composer.* app/symfony.* ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-progress

# Prod : dépendances + code, assets compilés et cache préchauffé pendant la construction
FROM base AS prod
ENV APP_ENV=prod APP_DEBUG=0
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY --from=vendor /var/www/app/vendor ./vendor
COPY app/ ./
RUN composer dump-autoload --classmap-authoritative --no-dev \
 && php bin/console importmap:install \
 && php bin/console asset-map:compile \
 && php bin/console assets:install public \
 && php bin/console cache:warmup \
 && chown -R www-data:www-data var
COPY docker/php/docker-entrypoint-prod.sh /usr/local/bin/docker-entrypoint-prod
RUN chmod +x /usr/local/bin/docker-entrypoint-prod
ENTRYPOINT ["docker-entrypoint-prod"]
CMD ["php-fpm"]

# Serveur web de prod : public/ vient de l'étape prod (avec les assets compilés)
FROM nginx:1.27-alpine AS nginx
COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=prod /var/www/app/public /var/www/app/public
