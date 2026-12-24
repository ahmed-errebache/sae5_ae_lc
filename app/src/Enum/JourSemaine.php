<?php

namespace App\Enum;

/**
 * Jour de la semaine, pour la préparation et la livraison des paniers.
 */
enum JourSemaine: string
{
    case Lundi = 'lundi';
    case Mardi = 'mardi';
    case Mercredi = 'mercredi';
    case Jeudi = 'jeudi';
    case Vendredi = 'vendredi';
    case Samedi = 'samedi';
    case Dimanche = 'dimanche';
}
