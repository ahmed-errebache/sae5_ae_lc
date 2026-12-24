<?php

namespace App\Tests\Entity;

use App\Entity\Abonnement;
use PHPUnit\Framework\TestCase;

/**
 * Vérifie le prix total d'un abonnement (test unitaire, sans base).
 */
final class AbonnementTest extends TestCase
{
    public function testMontantTotal(): void
    {
        $abonnement = (new Abonnement())
            ->setNbLivraisons(25)
            ->setPrixUnitaire('13.80');

        self::assertSame(345.0, $abonnement->getMontantTotal());
    }
}
