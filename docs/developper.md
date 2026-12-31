# Développer

Comment ajouter une page, une table, un composant ou un test. Les règles de branches et de commits sont dans
[CONTRIBUTING.md](../CONTRIBUTING.md).

Toutes les commandes se lancent à la racine du dépôt, application démarrée. Elles commencent par
`docker compose exec php`, qui veut dire « exécuter dans le conteneur php ».

## Ajouter une page

1. Créer le contrôleur et son template :
   ```bash
   docker compose exec php php bin/console make:controller NomController
   ```
2. Dans le contrôleur, choisir l'adresse et le nom de la route :
   ```php
   #[Route('/paniers', name: 'app_paniers')]
   ```
3. Écrire le HTML dans `templates/`, en reprenant la structure commune :
   ```twig
   {% extends 'base.html.twig' %}

   {% block title %}Titre de l'onglet{% endblock %}

   {% block body %}
       <h1>Titre de la page</h1>
   {% endblock %}
   ```
4. Ajouter le lien dans le menu (`templates/base.html.twig`) :
   ```twig
   <a href="{{ path('app_paniers') }}">Paniers</a>
   ```
5. Ajouter l'adresse à `tests/Controller/PagesTest.php`.

## Ajouter ou modifier une table

1. Créer l'entité, ou lui ajouter des champs (la commande pose les questions) :
   ```bash
   docker compose exec php php bin/console make:entity
   ```
2. Créer la migration, puis **relire** le fichier créé dans `migrations/` :
   ```bash
   docker compose exec php php bin/console make:migration
   ```
3. L'appliquer, à la base de dev puis à celle des tests :
   ```bash
   docker compose exec php php bin/console doctrine:migrations:migrate
   docker compose exec php php bin/console --env=test doctrine:migrations:migrate
   ```
4. Mettre à jour [le modèle de données](modele-donnees.md), et commiter l'entité avec sa migration.

Une entité se lit ainsi :

```php
#[ORM\Column(length: 255)]          // une colonne de 255 caractères au plus
private ?string $nom = null;

#[ORM\ManyToOne]                    // plusieurs stocks pour un même produit
#[ORM\JoinColumn(nullable: false)]  // le produit est obligatoire
private ?Produit $produit = null;
```

Pour lire la base dans un contrôleur, demander le repository en paramètre. Symfony le fournit :

```php
public function index(ProduitRepository $produits): Response
{
    return $this->render('produit/index.html.twig', [
        'produits' => $produits->findAll(),
    ]);
}
```

## Ajouter un composant mis à jour en direct

Un Live Component se compose de deux fichiers du même nom. `CommandeForm` sert de modèle :

- `src/Twig/Components/CommandeForm.php` : les données et les calculs ;
- `templates/components/CommandeForm.html.twig` : l'affichage.

Dans la classe, `#[LiveProp(writable: true)]` marque une valeur que l'utilisateur peut changer. Dans le template,
`data-model="nom"` relie un champ à cette valeur. Le composant s'affiche avec `{{ component('CommandeForm') }}`.

Une valeur envoyée par le navigateur peut toujours avoir été modifiée par l'utilisateur : la vérifier dans la classe
avant de l'enregistrer.

## Ajouter un test

| Pour vérifier | Classe à étendre | Exemple |
|---|---|---|
| Un calcul, une règle | `TestCase` | `tests/Entity/AbonnementTest.php` |
| Une classe qui lit la base | `KernelTestCase` | `tests/Twig/Components/CommandeFormTest.php` |
| Une page, un affichage | `WebTestCase` | `tests/Controller/PagesTest.php` |

La base de test est vide. Pour y mettre les données de `app:demo` le temps d'un test, utiliser le trait
`AvecDonneesDemo` et appeler `chargerDonneesDemo()`.

Le nom d'une méthode de test commence par `test`. La base de test se prépare une fois
(voir [README](../README.md#tests)). Pour lancer tous les tests, ou un seul :

```bash
docker compose exec php php bin/phpunit
docker compose exec php php bin/phpunit --filter testPrixMensuel
```

## Style du code

- **Lisible avant tout** : une ligne vide entre deux étapes, une valeur par ligne dans les grands tableaux.
- **Un commentaire dit à quoi sert** une classe ou pourquoi un choix a été fait. Il ne répète pas le code.
- **Noms en français** pour ce qui vient du métier (`panier`, `depot`, `prixMensuel`).
- **Une méthode, une tâche** : si elle devient longue, la découper.

## Trouver une erreur

- La **barre de débogage**, en bas des pages, ouvre le profiler : erreurs, requêtes SQL, temps de réponse.
- `dump($variable)` affiche le contenu d'une variable dans cette barre. À retirer avant de commiter.
- `docker compose logs -f php` suit les journaux du conteneur.
- `docker compose exec php php bin/console debug:router` liste toutes les adresses.
