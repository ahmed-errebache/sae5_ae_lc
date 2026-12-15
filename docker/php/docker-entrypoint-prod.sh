#!/bin/sh
set -e

# Prod : applique les migrations en attente avant de démarrer php-fpm
if [ "$1" = "php-fpm" ]; then
    php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration
    # les commandes ci-dessus tournent en root : rendre var/ à www-data (utilisateur de php-fpm)
    chown -R www-data:www-data var
fi

exec docker-php-entrypoint "$@"
