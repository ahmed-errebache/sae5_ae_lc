# Modèle de données

La base couvre toute l'application, pas seulement les parties que nous développons. Elle traduit le modèle conceptuel
de données (MCD) du rendu 6 : 22 entités, qui donnent 24 tables.

**Vocabulaire** : un « client » achète, un « adhérent » a une adhésion à l'association. Les deux sont des
utilisateurs.

## Vue d'ensemble

Ce schéma montre les tables utilisées par la commande, la composition des paniers et la carte. Il se lit ainsi :
`PRODUIT ||--o{ FORMULE` veut dire « un produit a plusieurs formules, une formule a un seul produit ».

```mermaid
erDiagram
    PRODUIT ||--o{ FORMULE : "proposé en"
    FORMULE ||--o{ ABONNEMENT : "choisie par"
    UTILISATEUR ||--o{ ABONNEMENT : "souscrit"
    ABONNEMENT ||--o{ LIVRAISON : "génère"
    ARRET ||--o{ LIVRAISON : "reçoit"
    POINT_DEPOT ||--o{ ARRET : "desservi par"
    TOURNEE ||--o{ ARRET : "passe par"
    PRODUIT ||--o{ STOCK : "stocké en"
    PRODUIT ||--o{ COMPOSITION : "panier composé"
    COMPOSITION ||--o{ LIGNE_COMPOSITION : "contient"
    PRODUIT ||--o{ LIGNE_COMPOSITION : "légume utilisé"
```

## Les tables

Chaque table correspond à une classe de `app/src/Entity/`, où chaque champ est expliqué.

### Jardin et personnes

| Table | Contenu | Liée à |
|---|---|---|
| `jardin` | La structure qui utilise l'application | |
| `utilisateur` | Toute personne : adhérent, client, salarié, chauffeur, bénévole | jardin, groupes, catégorie |
| `groupe` | Profil d'un utilisateur, avec ses droits | |
| `utilisateur_groupe` | Qui appartient à quel groupe | utilisateur, groupe |
| `categorie_client` | Type de client : particulier, AMAP, cantine… | jardin |
| `type_adhesion` | Formule d'adhésion et son tarif | jardin |
| `adhesion` | Adhésion d'une personne pour une période | utilisateur, type d'adhésion |
| `reglement` | Paiement reçu ou prévu | utilisateur |

### Catalogue et production

| Table | Contenu | Liée à |
|---|---|---|
| `produit` | Tout ce qui se vend : légume, panier, objet | jardin |
| `stock` | Quantité d'un produit disponible pour un mois | produit |
| `vente_marche` | Vente au magasin, sans abonnement | produit |
| `composition` | Contenu d'un panier pour un jour de livraison | produit (le panier), recette |
| `ligne_composition` | Un légume d'une composition, avec sa quantité | composition, produit (le légume) |
| `recette` | Recette de cuisine, commune à tous les jardins | |

### Abonnements

| Table | Contenu | Liée à |
|---|---|---|
| `formule` | Offre : un produit et une fréquence | produit |
| `abonnement` | Ce qu'une personne a souscrit | utilisateur, formule |
| `livraison` | Un panier à remettre, à une date et dans un lieu | abonnement, arrêt |

### Lieux et calendrier

| Table | Contenu | Liée à |
|---|---|---|
| `point_depot` | Lieu de retrait des paniers | jardin, catégorie (dépôt professionnel) |
| `tournee` | Parcours de livraison, avec son jour | jardin |
| `arret` | Passage d'une tournée dans un dépôt | tournée, point de dépôt |
| `saison` | Année du jardin | jardin |
| `fermeture` | Semaine sans livraison ou jour férié | saison |
| `calendrier` | Planning d'une tournée pour une fréquence | tournée, saison |
| `date_livraison` | Un jour de livraison d'un calendrier | calendrier |

## Les listes de valeurs

Certains champs n'acceptent que des valeurs prévues : fréquence, unité, statut… Chaque liste est un `enum` PHP dans
`app/src/Enum/`. Une valeur inconnue provoque une erreur au lieu d'être enregistrée.

```php
$formule->setFrequence(Frequence::Hebdomadaire); // enregistre « hebdo » dans la base
```

## Ce que la base interdit

En plus des liens obligatoires, la base refuse les doublons suivants :

| Table | Une seule ligne par |
|---|---|
| `utilisateur` | jardin et e-mail |
| `groupe` | nom |
| `stock` | produit et mois |
| `composition` | panier et jour de livraison |
| `ligne_composition` | composition et légume |
| `formule` | produit et fréquence |
| `tournee` | jardin et code |
| `arret` | tournée et point de dépôt |
| `calendrier` | tournée, saison, fréquence et série de semaines |

## Les différences avec le MCD du rendu 6

| Différence | Raison |
|---|---|
| `jardin` a une latitude et une longitude | La carte affiche aussi le jardin |
| Les horaires de retrait sont sur `arret`, plus sur `point_depot` | Un dépôt livré deux fois par semaine a deux horaires |
| Le montant total d'un abonnement et la valeur d'une composition ne sont pas enregistrés | Ils se calculent (`getMontantTotal()`, `getValeur()`) : ils ne peuvent donc pas être faux |

## Les mots de passe et les comptes bancaires

`utilisateur.mot_de_passe` et `point_depot.code_acces` ne contiennent jamais le texte d'origine, mais son empreinte,
calculée avec `password_hash()`. L'application n'a pas de page de connexion : le mot de passe reste vide, comme
l'IBAN et le BIC.
