<?php

namespace App\Tests\Twig\Components;

use App\Twig\Components\CommandeForm;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Vérifie les calculs du formulaire de commande, sans navigateur ni base (tests unitaires).
 */
final class CommandeFormTest extends TestCase
{
    public function testPrixMensuelNulSansPanier(): void
    {
        $form = new CommandeForm();

        self::assertNull($form->getPrixMensuel());
    }

    // Ce test est lancé une fois par ligne de prixMensuelProvider()
    #[DataProvider('prixMensuelProvider')]
    public function testPrixMensuel(string $panier, string $frequence, float $attendu): void
    {
        $form = new CommandeForm();
        $form->panier = $panier;
        $form->frequence = $frequence;

        self::assertSame($attendu, $form->getPrixMensuel());
    }

    /** Chaque ligne donne un panier, une fréquence et le prix attendu par mois */
    public static function prixMensuelProvider(): iterable
    {
        yield 'petit panier chaque semaine' => ['petit', 'hebdo', 48.0];
        yield 'grand panier toutes les 2 semaines' => ['grand', 'bimensuel', 36.0];
        yield 'grand panier chaque mois' => ['grand', 'mensuel', 18.0];
    }

    public function testCommandeCompleteAvecPanierEtDepot(): void
    {
        // Aucun choix
        $form = new CommandeForm();
        self::assertFalse($form->isComplet());

        // Un panier seulement
        $form->panier = 'petit';
        self::assertFalse($form->isComplet());

        // Un panier et un point de dépôt
        $form->depot = 'boulangerie';
        self::assertTrue($form->isComplet());
    }
}
