<?php

namespace App\Tests\Entity;

use App\Entity\Composition;
use App\Entity\LigneComposition;
use PHPUnit\Framework\TestCase;

/**
 * Vérifie la valeur d'un panier, calculée à partir de ses légumes (tests unitaires, sans base).
 */
final class CompositionTest extends TestCase
{
    public function testValeurNulleSansLegume(): void
    {
        $composition = new Composition();

        self::assertSame(0.0, $composition->getValeur());
    }

    public function testValeurSommeDesLegumes(): void
    {
        // Prix et quantités de l'outil actuel du jardin (cahier des charges § 13)
        $brocoli = (new LigneComposition())->setQuantite('1.000')->setPrixReference('1.95');
        $epinard = (new LigneComposition())->setQuantite('0.500')->setPrixReference('3.18');
        $poireau = (new LigneComposition())->setQuantite('0.400')->setPrixReference('2.20');

        $composition = (new Composition())
            ->addLigne($brocoli)
            ->addLigne($epinard)
            ->addLigne($poireau);

        // 1,95 + 1,59 + 0,88
        self::assertSame(4.42, $composition->getValeur());
    }
}
