<?php

namespace App\Tests;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * Remplit la base de test avec les données de app:demo, le temps d'un test.
 *
 * Appeler chargerDonneesDemo() au début du test. Tout se passe dans une transaction,
 * annulée à la fin : la base de test reste vide.
 */
trait AvecDonneesDemo
{
    private ?EntityManagerInterface $entityManager = null;

    private function chargerDonneesDemo(): void
    {
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $this->entityManager->beginTransaction();

        $application = new Application(self::$kernel);

        $commande = new CommandTester($application->find('app:demo'));
        $commande->execute([]);
        $commande->assertCommandIsSuccessful();

        // Oublie les objets créés : le test les relit dans la base, comme une vraie page
        $this->entityManager->clear();
    }

    protected function tearDown(): void
    {
        $this->entityManager?->rollback();
        $this->entityManager = null;

        parent::tearDown();
    }
}
