<?php

namespace App\Tests\Controller;

use App\Twig\Components\CommandeForm;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

/**
 * Vérifie ce que voit le client sur la page de commande (tests fonctionnels).
 */
final class CommandeControllerTest extends WebTestCase
{
    use InteractsWithLiveComponents;

    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/commande');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Commander un panier');

        // Rien n'est encore choisi : le récapitulatif invite à choisir un panier
        self::assertSelectorTextContains('aside', 'Choisissez un panier.');
    }

    public function testRecapitulatifMisAJourEnDirect(): void
    {
        $composant = $this->createLiveComponent(CommandeForm::class);

        // Le client fait ses trois choix
        $composant
            ->set('panier', 'grand')
            ->set('frequence', 'bimensuel')
            ->set('depot', 'boulangerie');

        $html = (string) $composant->render();

        // Le prix et le lieu sont affichés : 18 € x 2 livraisons = 36 €
        self::assertStringContainsString('36,00 € / mois', $html);
        self::assertStringContainsString('Retrait : Boulangerie du centre', $html);

        // Le bouton n'est plus désactivé
        self::assertStringNotContainsString('disabled>Valider', $html);
    }
}
