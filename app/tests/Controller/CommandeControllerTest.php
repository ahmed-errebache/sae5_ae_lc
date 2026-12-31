<?php

namespace App\Tests\Controller;

use App\Repository\PointDepotRepository;
use App\Repository\ProduitRepository;
use App\Tests\AvecDonneesDemo;
use App\Twig\Components\CommandeForm;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\UX\LiveComponent\Test\InteractsWithLiveComponents;

/**
 * Vérifie ce que voit le client sur la page de commande (tests fonctionnels).
 */
final class CommandeControllerTest extends WebTestCase
{
    use AvecDonneesDemo;
    use InteractsWithLiveComponents;

    public function testIndex(): void
    {
        $client = static::createClient();
        $this->chargerDonneesDemo();

        $client->request('GET', '/commande');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Commander un panier');

        // Rien n'est encore choisi : le récapitulatif invite à choisir un panier
        self::assertSelectorTextContains('aside', 'Choisissez un panier.');

        // Seule la mairie, qui est complète, ne peut pas être choisie
        self::assertSelectorCount(1, 'input[name="depot"][disabled]');
    }

    public function testRecapitulatifMisAJourEnDirect(): void
    {
        $client = static::createClient();
        $this->chargerDonneesDemo();

        // Garde la même connexion d'une mise à jour à l'autre, donc les données de démonstration
        $client->disableReboot();

        $panier = self::getContainer()->get(ProduitRepository::class)->findOneBy(['nom' => 'Panier familial']);
        $depot = self::getContainer()->get(PointDepotRepository::class)->findOneBy(['nom' => 'Boulangerie du centre']);

        $composant = $this->createLiveComponent(CommandeForm::class, client: $client);

        // Le client fait ses choix. Le navigateur envoie toujours du texte.
        $composant
            ->set('panier', (string) $panier->getId())
            ->set('frequence', 'bimensuel')
            ->set('depot', (string) $depot->getId())
            ->set('tournee', (string) $depot->getArrets()->first()->getTournee()->getId());

        // La première date proposée, lue dans la page
        $date = $composant->render()->crawler()->filter('input[name="livraison"]')->first()->attr('value');
        $composant->set('livraison', $date);

        $html = (string) $composant->render();

        // Le prix et le lieu sont affichés : 23,70 € x 2 livraisons = 47,40 €
        self::assertStringContainsString('47,40 € / mois', $html);
        self::assertStringContainsString('Retrait : Boulangerie du centre, mercredi 16h-19h', $html);

        self::assertStringContainsString('Première livraison : '.date('d/m/Y', strtotime($date)), $html);

        // Le bouton n'est plus désactivé
        self::assertStringNotContainsString('disabled>Valider', $html);
    }
}
