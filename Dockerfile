# syntax=docker/dockerfile:1

# Recette des images Docker de l'application.
# Elle est découpée en étapes : chaque « FROM … AS nom » en commence une nouvelle.
# Les fichiers Compose choisissent l'étape à construire avec « target: nom ».
#
#   base    PHP et ses extensions, communs à toutes les étapes suivantes
#   dev     image de développement
#   vendor  dépendances PHP de production
#   prod    application complète pour la production
#   nginx   serveur web de production


# ----------------------------------------------------------------------------
# base : PHP, ses extensions et Composer
# ----------------------------------------------------------------------------
FROM php:8.5-fpm-alpine AS base

# Extensions PHP :
#   pdo_pgsql  communiquer avec PostgreSQL
#   intl       gérer les textes, dates et nombres selon la langue (recommandée par Symfony)
#
# Les outils de compilation (.build-deps) ne servent que pendant l'installation.
# Ils sont supprimés dans la même instruction, sinon ils resteraient dans l'image.
RUN apk add --no-cache icu-libs libpq \
 && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS icu-dev postgresql-dev \
 && docker-php-ext-install -j$(nproc) intl pdo_pgsql \
 && apk del .build-deps

# Composer, copié depuis son image officielle
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN echo 'date.timezone = Europe/Paris' > "$PHP_INI_DIR/conf.d/zz-timezone.ini"

WORKDIR /var/www/app


# ----------------------------------------------------------------------------
# dev : le code n'est pas copié, il est lu directement dans le dossier app/
# (voir les volumes de compose.override.yaml)
# ----------------------------------------------------------------------------
FROM base AS dev

# En dev seulement, PHP tourne en root : il partage ainsi le cache (var/) avec les commandes
# lancées à la main, sans problème de droits. L'option -R autorise ce fonctionnement.
RUN printf '[www]\nuser = root\ngroup = root\n' > /usr/local/etc/php-fpm.d/zz-dev.conf

CMD ["php-fpm", "-R"]


# ----------------------------------------------------------------------------
# vendor : dépendances PHP de production, sans le code
# Docker garde le résultat en mémoire tant que composer.json et composer.lock ne changent pas.
# ----------------------------------------------------------------------------
FROM base AS vendor

COPY app/composer.* app/symfony.* ./

RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-progress


# ----------------------------------------------------------------------------
# prod : dépendances + code, tout est prêt avant le démarrage
# ----------------------------------------------------------------------------
FROM base AS prod

ENV APP_ENV=prod APP_DEBUG=0

# Réglages de PHP recommandés pour la production (erreurs masquées aux visiteurs)
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY --from=vendor /var/www/app/vendor ./vendor
COPY app/ ./

# Dans l'ordre :
#   1. préparer le chargement automatique des classes
#   2. télécharger les bibliothèques JavaScript
#   3. copier le CSS et le JavaScript dans public/assets
#   4. copier les fichiers publics des bundles dans public/bundles
#   5. préparer le cache de Symfony
#   6. donner var/ à www-data, l'utilisateur de PHP
RUN composer dump-autoload --classmap-authoritative --no-dev \
 && php bin/console importmap:install \
 && php bin/console asset-map:compile \
 && php bin/console assets:install public \
 && php bin/console cache:warmup \
 && chown -R www-data:www-data var

# Script lancé à chaque démarrage du conteneur (applique les migrations)
COPY docker/php/docker-entrypoint-prod.sh /usr/local/bin/docker-entrypoint-prod
RUN chmod +x /usr/local/bin/docker-entrypoint-prod

ENTRYPOINT ["docker-entrypoint-prod"]
CMD ["php-fpm"]


# ----------------------------------------------------------------------------
# nginx : serveur web de production
# ----------------------------------------------------------------------------
FROM nginx:1.27-alpine AS nginx

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

# Seul le dossier public/ est copié : le code PHP reste dans l'autre image
COPY --from=prod /var/www/app/public /var/www/app/public
