<?php

namespace App\Tests\Controller;

use App\Tests\AvecDonneesDemo;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Vérifie les lieux envoyés à la carte (test fonctionnel).
 */
final class CarteControllerTest extends WebTestCase
{
    use AvecDonneesDemo;

    public function testLieuxAffiches(): void
    {
        $client = static::createClient();
        $this->chargerDonneesDemo();

        $page = $client->request('GET', '/carte');

        self::assertResponseIsSuccessful();

        // Les données lues par carte_controller.js
        $depots = json_decode($page->filter('.map')->attr('data-carte-depots-value'), true);

        // Le jardin, puis les dépôts. La cantine, dépôt professionnel, n'y est pas.
        self::assertSame(
            ['Jardin de Cocagne (démo)', 'Boulangerie du centre', 'CE Usine Vosges', 'Mairie annexe', 'Médiathèque'],
            array_column($depots, 'nom'),
        );

        // Un dépôt livré deux fois par semaine affiche ses deux créneaux
        self::assertSame('Mercredi 16h-19h, vendredi 16h-19h', $depots[1]['creneaux']);

        // Seule la mairie est complète
        self::assertSame([false, false, false, true, false], array_column($depots, 'complet'));
    }
}
