# SAÉ 5 — Réseau Cocagne
Binôme : Lucas Charpentier, Ahmed Errebache — BUT3 Informatique, IUT de Saint-Dié

## Stack
Symfony 7.4 · PHP 8.5-FPM · PostgreSQL 16 · nginx 1.27 · Docker Compose

## Documentation
- [Architecture](docs/architecture.md) : le chemin d'une page, le rôle de chaque fichier et de chaque bibliothèque
- [Docker](docs/docker.md) : les services, le dev et la production, ajouter un service
- [Développer](docs/developper.md) : ajouter une page, une table, un composant ou un test
- [Modèle de données](docs/modele-donnees.md) : les tables et leurs liens
- [Contribuer](CONTRIBUTING.md) : branches, commits et pull requests

## Lancer le projet (dev)
```bash
cp .env.example .env          # puis changer les mots de passe
docker compose up -d --build
docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec php php bin/console app:demo   # données de démonstration
```
À chaque démarrage, le service `composer` installe les dépendances (`composer install`, qui lance aussi
`importmap:install`) puis s'arrête ; `php` démarre ensuite. La première fois, comptez une à deux minutes.
Suivre l'avancement avec `docker compose logs -f composer`.

- Application : http://localhost:8080
- Adminer (dev seulement) : http://localhost:8080/adminer/ (serveur `database`, identifiants du fichier `.env`)
- Profiler Symfony (dev seulement) : barre de débogage en bas des pages, détail sur http://localhost:8080/_profiler/

Le port publié se change dans `.env` (`HTTP_PORT`), puis `docker compose up -d`.

## Commandes utiles
```bash
docker compose run --rm composer                                # réinstaller les dépendances PHP et JS
docker compose exec php php bin/console importmap:install       # réinstaller seulement les dépendances JS
docker compose exec php php bin/console make:entity
docker compose exec php php bin/console make:migration
docker compose exec php php bin/console doctrine:migrations:migrate
docker compose down                                             # arrêter (ajouter -v pour effacer la base)
```

## Tests
```bash
# la première fois, puis après chaque nouvelle migration : préparer la base de test (cocagne_test)
docker compose exec php php bin/console --env=test doctrine:database:create --if-not-exists
docker compose exec php php bin/console --env=test doctrine:migrations:migrate --no-interaction

docker compose exec php php bin/phpunit
```
Les mêmes vérifications tournent sur GitHub Actions à chaque pull request et sur `main`
([.github/workflows/ci.yml](.github/workflows/ci.yml)) : `composer validate` et `audit`, `lint:container`,
`lint:twig`, `lint:yaml`, schéma Doctrine, PHPUnit, et construction des images de production.

## Production
Les images de production sont construites et publiées par la CI à chaque push sur `main`, sur GitHub Container Registry :
`ghcr.io/ahmed-errebache/sae5_ae_lc/php` et `ghcr.io/ahmed-errebache/sae5_ae_lc/nginx` (étiquettes `latest` et `sha-…`).
Il suffit de `compose.yaml` et d'un `.env` (copié de `.env.example`) :
```bash
docker compose -f compose.yaml pull
docker compose -f compose.yaml up -d
docker compose -f compose.yaml exec php php bin/console app:demo   # la première fois : données de démonstration
```
Pour construire la production en local plutôt que la télécharger : `docker compose -f compose.yaml up -d --build`.

Seul `compose.yaml` est lu (pas d'Adminer ni de service `composer`). Les images contiennent le code, les dépendances
et les assets compilés ; les migrations sont appliquées au démarrage du conteneur `php`. `IMAGE_TAG` dans `.env`
choisit une version précise (`sha-xxxxxxx`). En dev, l'image PHP s'appelle `charpentier_errebache/php:dev`.

## Licence
[GNU AGPL-3.0-or-later](LICENSE) : toute version modifiée mise à disposition, y compris en ligne, doit partager son code source.
