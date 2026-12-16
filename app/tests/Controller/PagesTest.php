<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class PagesTest extends WebTestCase
{
    #[DataProvider('pagesProvider')]
    public function testPageAccessible(string $url): void
    {
        $client = static::createClient();
        $client->request('GET', $url);

        self::assertResponseIsSuccessful();
    }

    public static function pagesProvider(): iterable
    {
        yield 'accueil' => ['/'];
        yield 'commande' => ['/commande'];
        yield 'carte des points de dépôt' => ['/carte'];
    }
}
