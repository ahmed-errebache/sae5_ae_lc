# Architecture

Cette page explique comment l'application est construite et à quoi sert chaque fichier.
Voir aussi [Docker](docker.md), [Développer](developper.md) et le [modèle de données](modele-donnees.md).

## Vue d'ensemble

```mermaid
flowchart LR
    N[Navigateur] -->|demande une page| W[nginx<br>serveur web]
    W -->|CSS, JavaScript, images| N
    W -->|le reste| P[php<br>Symfony]
    P <-->|requêtes SQL| B[(database<br>PostgreSQL)]
```

Chaque bloc de droite est un conteneur Docker. La carte et le formulaire de commande lisent la base. Tant qu'elle est
vide, ils n'ont rien à proposer : `app:demo` la remplit avec des
[données de démonstration](modele-donnees.md#les-données-de-démonstration).

## Le chemin d'une page

Exemple avec `/carte` :

1. Le navigateur demande `/carte` à nginx. Ce n'est pas un fichier : nginx transmet à `public/index.php`.
2. `index.php` démarre Symfony (`src/Kernel.php`).
3. Symfony cherche la route `/carte` et trouve `CarteController::index()`.
4. Le contrôleur demande les données à la base : `PointDepotRepository::findPourLePublic()` renvoie les dépôts, sans les
   professionnels.
5. Il les donne au template `templates/carte/index.html.twig`, qui produit le HTML.
6. Le navigateur affiche la page, puis `carte_controller.js` dessine la carte.

La page `/commande` ajoute une étape : à chaque choix, le composant `CommandeForm` est recalculé sur le serveur,
et seul le formulaire est mis à jour, sans recharger la page. Il utilise la même méthode `findPourLePublic()` : la carte
et le formulaire partent donc de la même liste de dépôts.

Dans ce formulaire, chaque choix dépend des précédents :

1. le dépôt donne les jours de retrait, un par tournée qui le dessert ;
2. le jour et la fréquence donnent les 4 prochaines dates possibles, au moins 2 jours après la commande, car le panier
   est préparé la veille de la livraison ;
3. la date choisie donne la série de semaines de l'abonnement (voir `calendrier` dans le
   [modèle de données](modele-donnees.md)).

Rien n'est choisi à la place du client. Quand un choix change, `CommandeForm::effacerChoixIndisponibles()` garde le jour
et la date s'ils sont toujours proposés. Sinon, il les efface et le client choisit de nouveau.

## Où se trouve quoi

### À la racine : ce qui fait tourner l'application

| Fichier | Rôle |
|---|---|
| `Dockerfile` | Recette des images Docker |
| `compose.yaml` | Services de production |
| `compose.override.yaml` | Ajouts pour le développement |
| `docker/` | Réglages de nginx et script de démarrage de la production |
| `.env.example` | Modèle du fichier `.env` (mots de passe, port) |
| `.github/workflows/ci.yml` | Vérifications automatiques sur GitHub |

### Dans `app/` : l'application Symfony

| Dossier ou fichier | Rôle |
|---|---|
| `src/Controller/` | Une classe par page : reçoit la demande, renvoie la réponse |
| `src/Command/` | Commandes à lancer dans le terminal, comme `app:demo` |
| `src/Twig/Components/` | Composants d'interface, comme le formulaire de commande |
| `src/Entity/` | Une classe par table de la base |
| `src/Enum/` | Listes de valeurs autorisées : fréquences, unités, statuts… |
| `src/Repository/` | Recherches dans chaque table |
| `templates/` | Le HTML des pages (Twig) |
| `assets/` | Le CSS et le JavaScript |
| `migrations/` | Évolutions successives de la base |
| `tests/` | Tests automatiques |
| `config/` | Réglages de Symfony, un fichier par outil |
| `public/` | Seul dossier visible depuis un navigateur |

### Les fichiers gérés par un outil

On ne les modifie pas à la main : l'outil les réécrit.

| Fichier | Géré par | Contenu |
|---|---|---|
| `composer.lock` | Composer | Version exacte de chaque dépendance PHP |
| `symfony.lock` | Symfony Flex | Fichiers de configuration déjà installés |
| `importmap.php` | `importmap:require` | Bibliothèques JavaScript |
| `config/bundles.php` | Symfony Flex | Bundles activés |
| `config/reference.php` | Symfony | Aide à la saisie, non commitée |

`composer.json` liste les dépendances voulues. Il change surtout avec `composer require` et `composer remove`.

## Les bibliothèques, et pourquoi elles sont là

| Bibliothèque | Utilité |
|---|---|
| Symfony, avec Twig | Structure de l'application et pages HTML |
| Doctrine | Lien entre les classes PHP et la base |
| Symfony UX Live Component | Formulaire mis à jour en direct sans écrire de JavaScript |
| AssetMapper | CSS et JavaScript servis sans installer Node.js |
| Stimulus | Lien entre le HTML et le JavaScript de la carte |
| Leaflet | Affichage de la carte |
| PHPUnit | Tests (dev seulement) |
| MakerBundle, Profiler | Génération de code et débogage (dev seulement) |

Une bibliothèque n'est ajoutée que si une fonctionnalité demandée en a besoin.
