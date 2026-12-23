#!/bin/sh
# Script de démarrage du conteneur php en production.

# Arrêt à la première erreur
set -e

# Seulement au démarrage du serveur PHP, pas pour une commande lancée à la main
if [ "$1" = "php-fpm" ]; then
    # Met la base à jour si de nouvelles migrations sont livrées avec cette version
    php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

    # La commande précédente tourne en root : rend var/ à www-data, l'utilisateur de PHP
    chown -R www-data:www-data var
fi

# Continue avec le démarrage normal de l'image PHP officielle
exec docker-php-entrypoint "$@"
