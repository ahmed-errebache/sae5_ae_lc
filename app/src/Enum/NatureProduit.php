<?php

namespace App\Enum;

/**
 * Ce qu'est un produit : un produit simple, un panier ou un objet.
 */
enum NatureProduit: string
{
    /** Légume, fruit, œufs… */
    case Elementaire = 'elementaire';

    /** Un panier, composé de plusieurs produits */
    case Lot = 'lot';

    /** Sac, bon cadeau… */
    case NonAlimentaire = 'non_alimentaire';
}
