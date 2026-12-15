<?php

namespace App\Tests\Twig\Components;

use App\Twig\Components\CommandeForm;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CommandeFormTest extends TestCase
{
    public function testPrixMensuelNulSansPanier(): void
    {
        $form = new CommandeForm();

        self::assertNull($form->getPrixMensuel());
    }

    #[DataProvider('prixMensuelProvider')]
    public function testPrixMensuel(string $panier, string $frequence, float $attendu): void
    {
        $form = new CommandeForm();
        $form->panier = $panier;
        $form->frequence = $frequence;

        self::assertSame($attendu, $form->getPrixMensuel());
    }

    public static function prixMensuelProvider(): iterable
    {
        yield 'petit panier chaque semaine' => ['petit', 'hebdo', 48.0];
        yield 'grand panier toutes les 2 semaines' => ['grand', 'bimensuel', 36.0];
        yield 'grand panier chaque mois' => ['grand', 'mensuel', 18.0];
    }

    public function testCommandeCompleteAvecPanierEtDepot(): void
    {
        $form = new CommandeForm();
        self::assertFalse($form->isComplet());

        $form->panier = 'petit';
        self::assertFalse($form->isComplet());

        $form->depot = 'boulangerie';
        self::assertTrue($form->isComplet());
    }
}
