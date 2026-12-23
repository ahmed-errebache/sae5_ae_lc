<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Vérifie que chaque page publique s'affiche sans erreur.
 */
final class PagesTest extends WebTestCase
{
    // Ce test est lancé une fois par adresse de pagesProvider()
    #[DataProvider('pagesProvider')]
    public function testPageAccessible(string $url): void
    {
        $client = static::createClient();
        $client->request('GET', $url);

        self::assertResponseIsSuccessful();
    }

    /** Les pages à vérifier : ajouter une ligne ici pour chaque nouvelle page */
    public static function pagesProvider(): iterable
    {
        yield 'accueil' => ['/'];
        yield 'commande' => ['/commande'];
        yield 'carte des points de dépôt' => ['/carte'];
    }
}
