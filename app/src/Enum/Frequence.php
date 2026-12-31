<?php

namespace App\Enum;

/**
 * Rythme des livraisons d'un abonnement.
 */
enum Frequence: string
{
    /** Chaque semaine */
    case Hebdomadaire = 'hebdo';

    /** Toutes les 2 semaines */
    case Quinzaine = 'bimensuel';

    /** Chaque mois */
    case Mensuelle = 'mensuel';

    /** Texte affiché aux clients */
    public function getLibelle(): string
    {
        return match ($this) {
            self::Hebdomadaire => 'Chaque semaine',
            self::Quinzaine => 'Toutes les 2 semaines',
            self::Mensuelle => 'Chaque mois',
        };
    }
}
