# Docker

Docker fait tourner chaque partie de l'application dans un conteneur : un environnement isolé, identique sur toutes les
machines. Il n'y a donc ni PHP ni PostgreSQL à installer soi-même.

- Une **image** est un modèle prêt à l'emploi ; un **conteneur** est une image en cours d'exécution.
- Un **volume** garde des données quand le conteneur est supprimé.
- **Docker Compose** démarre tous les conteneurs ensemble, à partir des fichiers `compose*.yaml`.

## Dev et production

| | Dev | Production |
|---|---|---|
| Commande | `docker compose up -d --build` | `docker compose -f compose.yaml up -d` |
| Fichiers lus | `compose.yaml` et `compose.override.yaml` | `compose.yaml` seulement |
| Code | lu dans le dossier `app/`, modifiable en direct | copié dans l'image |
| Images | construites sur la machine | construites par la CI, téléchargées avec `pull` |
| Migrations | lancées à la main | appliquées au démarrage |
| Adminer et profiler | oui | non |

## Les services

| Service | Rôle | Dev | Production |
|---|---|---|---|
| `nginx` | Reçoit les visiteurs ; le seul avec un port publié | oui | oui |
| `php` | Exécute Symfony | oui | oui |
| `database` | PostgreSQL | oui | oui |
| `composer` | Installe les dépendances, puis s'arrête | oui | non |
| `adminer` | Consulte la base, sur `/adminer/` | oui | non |

Les services démarrent dans l'ordre : `php` attend que `database` réponde et que `composer` ait terminé.
Voir `composer` à l'arrêt dans Docker Desktop est donc normal.

## Les réseaux

- `backend` relie les services entre eux, sans accès à Internet : la base n'est pas joignable de l'extérieur.
- `frontend` est relié à l'extérieur : `nginx` y publie son port.

Dans un réseau Docker, un service s'appelle par son nom : Symfony se connecte à la base avec l'adresse `database:5432`.

## Les étapes du Dockerfile

```mermaid
flowchart LR
    base --> dev
    base --> vendor
    base --> prod
    vendor -->|dépendances| prod
    prod -->|dossier public/| nginx
```

L'image `dev` est utilisée en développement, les images `prod` et `nginx` en production. L'étape `vendor` ne sert
qu'à la construction : tant que `composer.lock` ne change pas, Docker réutilise son résultat.

## Ajouter un service

1. **Choisir l'image** sur [Docker Hub](https://hub.docker.com), avec une version précise (jamais `latest`).
2. **Choisir le fichier** : `compose.yaml` si la production en a besoin, `compose.override.yaml` si c'est un outil de dev.
3. **Décrire le service** :
   ```yaml
   # À quoi sert ce service, en une phrase
   nom-du-service:
     image: nom-de-l-image:version
     volumes:
       - nom_du_service_data:/dossier/des/donnees
     networks:
       - backend
   ```
   Le volume n'est utile que si le service garde des données. Il se déclare aussi dans `volumes:`, en bas du fichier.
   Un service qui doit télécharger quelque chose a besoin du réseau `frontend`.
4. **Placer les réglages dans `.env`** : mots de passe et ports, avec un exemple dans `.env.example`.
5. **Démarrer et vérifier** : `docker compose up -d`, puis `docker compose ps` et `docker compose logs nom-du-service`.
6. **Compléter cette page** : une ligne dans le tableau des services.

Depuis Symfony, l'adresse du service est son nom, par exemple `http://nom-du-service:port`.

## En cas de problème

| Problème | Solution |
|---|---|
| L'application ne répond pas | `docker compose ps -a`, puis `docker compose logs php` |
| `php` ne démarre pas | Souvent `composer` en échec : `docker compose logs composer` |
| Le port est déjà utilisé | Changer `HTTP_PORT` dans `.env`, puis `docker compose up -d` |
| Une table n'existe pas | `docker compose exec php php bin/console doctrine:migrations:migrate` |
| Le mot de passe de la base est refusé | Il a changé dans `.env` après la création de la base. `docker compose down -v` repart de zéro, mais **efface les données** |
