<?php

namespace App\Tests\Command;

use App\Command\DemoCommand;
use App\Enum\Frequence;
use App\Repository\CalendrierRepository;
use App\Repository\DateLivraisonRepository;
use App\Repository\FormuleRepository;
use App\Repository\JardinRepository;
use App\Repository\PointDepotRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * Vérifie les données créées par app:demo, dans la base de test.
 *
 * Chaque test se déroule dans une transaction, annulée à la fin : la base de test reste vide.
 */
final class DemoCommandTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;
    private CommandTester $commande;

    protected function setUp(): void
    {
        $application = new Application(self::bootKernel());

        $this->commande = new CommandTester($application->find('app:demo'));
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);

        $this->entityManager->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->entityManager->rollback();

        parent::tearDown();
    }

    public function testCreeLesDonnees(): void
    {
        $this->commande->execute([]);
        $this->commande->assertCommandIsSuccessful();

        // 2 paniers proposés à 3 fréquences
        self::assertSame(6, self::getContainer()->get(FormuleRepository::class)->count());

        // Le code du dépôt réservé est haché, et reste vérifiable
        $usine = self::getContainer()->get(PointDepotRepository::class)->findOneBy(['nom' => 'CE Usine Vosges']);
        self::assertTrue(password_verify(DemoCommand::CODE_DEPOT_RESERVE, $usine->getCodeAcces()));
    }

    public function testCalendriersSurToutesLesSemaines(): void
    {
        $this->commande->execute([]);

        $calendriers = self::getContainer()->get(CalendrierRepository::class);

        // Pour 2 tournées : 1 série chaque semaine, 2 toutes les 2 semaines, 4 chaque mois
        self::assertSame(2, $calendriers->count(['frequence' => Frequence::Hebdomadaire]));
        self::assertSame(4, $calendriers->count(['frequence' => Frequence::Quinzaine]));
        self::assertSame(8, $calendriers->count(['frequence' => Frequence::Mensuelle]));

        // Quelle que soit la fréquence, les séries couvrent les 50 semaines : 50 x 2 tournées x 3 fréquences
        self::assertSame(300, self::getContainer()->get(DateLivraisonRepository::class)->count());
    }

    public function testLivraisonDecaleeUnJourFerie(): void
    {
        $this->commande->execute([]);

        $dates = self::getContainer()->get(DateLivraisonRepository::class);

        self::assertSame(0, $dates->count(['datePrevue' => new \DateTimeImmutable('2027-07-14')]));

        // Une date par fréquence, remise au lendemain
        self::assertSame(3, $dates->count([
            'datePrevue' => new \DateTimeImmutable('2027-07-15'),
            'dateInitiale' => new \DateTimeImmutable('2027-07-14'),
        ]));
    }

    public function testNAjouteRienSiLaBaseEstRemplie(): void
    {
        $this->commande->execute([]);
        $this->commande->execute([]);

        self::assertStringContainsString('rien n’a été ajouté', $this->commande->getDisplay());
        self::assertSame(1, self::getContainer()->get(JardinRepository::class)->count());
    }
}
