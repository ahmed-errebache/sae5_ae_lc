<?php

namespace App\Tests\Controller;

use App\Twig\Components\CommandeForm;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

final class CommandeControllerTest extends WebTestCase
{
    use InteractsWithLiveComponents;

    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/commande');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Commander un panier');
        self::assertSelectorTextContains('aside', 'Choisissez un panier.');
    }

    public function testRecapitulatifMisAJourEnDirect(): void
    {
        $composant = $this->createLiveComponent(CommandeForm::class);

        $composant->set('panier', 'grand')->set('frequence', 'bimensuel')->set('depot', 'boulangerie');

        $html = (string) $composant->render();
        self::assertStringContainsString('36,00 € / mois', $html);
        self::assertStringContainsString('Retrait : Boulangerie du centre', $html);
        self::assertStringNotContainsString('disabled>Valider', $html);
    }
}
