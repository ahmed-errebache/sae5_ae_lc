<?php

namespace App\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

/**
 * Formulaire de commande, mis à jour à chaque choix sans recharger la page (Live Component).
 *
 * À chaque choix, le navigateur envoie les valeurs au serveur. Symfony remplit les propriétés
 * ci-dessous, puis renvoie le HTML du template components/CommandeForm.html.twig recalculé.
 */
#[AsLiveComponent]
final class CommandeForm
{
    // Obligatoire dans un Live Component : permet au serveur de renvoyer le formulaire à jour
    use DefaultActionTrait;

    // ------------------------------------------------------------------
    // Choix du client
    // LiveProp garde la valeur entre deux mises à jour ;
    // writable: true autorise le formulaire à la modifier.
    // ------------------------------------------------------------------

    /** Code du panier choisi (voir getPaniers), null tant que rien n'est choisi */
    #[LiveProp(writable: true)]
    public ?string $panier = null;

    /** Code de la fréquence choisie (voir getFrequences) */
    #[LiveProp(writable: true)]
    public string $frequence = 'hebdo';

    /** Code du point de dépôt choisi (voir getDepots), null tant que rien n'est choisi */
    #[LiveProp(writable: true)]
    public ?string $depot = null;

    // ------------------------------------------------------------------
    // Valeurs proposées
    // Données de démonstration, en attendant celles de la base.
    // ------------------------------------------------------------------

    /** Les paniers, avec leur prix en euros pour une livraison */
    public function getPaniers(): array
    {
        return [
            'petit' => [
                'nom' => 'Petit panier',
                'prix' => 12.0,
            ],
            'grand' => [
                'nom' => 'Grand panier',
                'prix' => 18.0,
            ],
        ];
    }

    /** Les fréquences, avec le nombre de livraisons par mois */
    public function getFrequences(): array
    {
        return [
            'hebdo' => [
                'label' => 'Chaque semaine',
                'parMois' => 4,
            ],
            'bimensuel' => [
                'label' => 'Toutes les 2 semaines',
                'parMois' => 2,
            ],
            'mensuel' => [
                'label' => 'Chaque mois',
                'parMois' => 1,
            ],
        ];
    }

    /** Les points de dépôt, avec le nombre de places restantes (0 = complet) */
    public function getDepots(): array
    {
        return [
            'boulangerie' => [
                'nom' => 'Boulangerie du centre',
                'categorie' => 'public',
                'places' => 5,
                'creneau' => 'Mercredi 16h-19h',
            ],
            'mairie' => [
                'nom' => 'Mairie annexe',
                'categorie' => 'public',
                'places' => 0,
                'creneau' => 'Jeudi 17h-19h',
            ],
            'ce-usine' => [
                'nom' => 'CE Usine Vosges',
                'categorie' => 'reserve',
                'places' => 8,
                'creneau' => 'Vendredi 12h-14h',
                'mention' => 'Réservé aux salariés de l’entreprise',
            ],
        ];
    }

    // ------------------------------------------------------------------
    // Valeurs calculées à partir des choix
    // ------------------------------------------------------------------

    /** Prix par mois en euros, null tant qu'aucun panier n'est choisi */
    public function getPrixMensuel(): ?float
    {
        if ($this->panier === null) {
            return null;
        }

        $prixDuPanier = $this->getPaniers()[$this->panier]['prix'];
        $livraisonsParMois = $this->getFrequences()[$this->frequence]['parMois'];

        return $prixDuPanier * $livraisonsParMois;
    }

    /** Vrai si la commande peut être validée : un panier et un point de dépôt sont choisis */
    public function isComplet(): bool
    {
        return $this->panier !== null && $this->depot !== null;
    }
}
