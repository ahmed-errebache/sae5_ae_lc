# Contribuer

Ce dépôt suit quelques règles simples pour que `main` reste toujours fonctionnelle.

## Branches
- `main` est la branche de référence : elle doit toujours démarrer et passer la CI. On n'y pousse jamais directement.
- Chaque changement se fait sur une branche partant de `main` à jour, nommée selon son type :
  - `feat/…` : nouvelle fonctionnalité (`feat/composition-paniers`) ;
  - `fix/…` : correction ;
  - `docs/…` : documentation ;
  - `chore/…` : outillage, dépendances, configuration ;
  - `test/…`, `ci/…` si le changement ne concerne que les tests ou l'intégration continue.
- Une branche porte un seul sujet ; elle est supprimée après sa fusion.

## Commits
Messages en français, au format [Conventional Commits](https://www.conventionalcommits.org/fr/) :
```
type: description courte à l'impératif ou au nominal
```
Types utilisés : `feat`, `fix`, `docs`, `chore`, `test`, `ci`, `refactor`. Exemples tirés de l'historique :
- `feat: prototype de carte des points de dépôt (Leaflet)`
- `fix: mode production (assets compilés, migrations au démarrage, images distinctes)`
- `ci: vérifications et tests sur GitHub Actions`

Un commit = un changement cohérent, qui laisse l'application dans un état qui fonctionne.

## Pull requests
1. Pousser la branche et ouvrir une pull request vers `main`, avec une description de ce qui change et de la façon
   dont ça a été vérifié.
2. La CI ([.github/workflows/ci.yml](.github/workflows/ci.yml)) doit être verte : `composer validate` et `audit`,
   lints (conteneur, Twig, YAML), schéma Doctrine et PHPUnit. Une pull request en échec n'est pas fusionnée.
3. Fusion par un membre du binôme (merge commit), puis suppression de la branche.

À chaque fusion sur `main`, la CI publie les images de production sur GitHub Container Registry.

## Avant de pousser
```bash
docker compose exec php composer validate --strict
docker compose exec php php bin/console lint:container
docker compose exec php php bin/console lint:twig templates
docker compose exec php php bin/console lint:yaml config --parse-tags
docker compose exec php php bin/console doctrine:schema:validate
docker compose exec php php bin/phpunit
```
Une modification de la base passe toujours par une migration (`make:migration`), commitée avec l'entité.

Le style du code et la marche à suivre pour ajouter une page, une table ou un test : [docs/developper.md](docs/developper.md).

## Licence
Le projet est sous licence [AGPL-3.0-or-later](LICENSE). En contribuant, vous acceptez que vos contributions soient
publiées sous cette licence : toute version modifiée mise à disposition, y compris en ligne, doit partager son code source.
