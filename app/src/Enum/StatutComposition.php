<?php

namespace App\Enum;

/**
 * Où en est la composition d'un panier.
 */
enum StatutComposition: string
{
    /** Proposée, encore modifiable */
    case Brouillon = 'brouillon';

    /** Définitive, visible par les clients */
    case Validee = 'validee';
}
