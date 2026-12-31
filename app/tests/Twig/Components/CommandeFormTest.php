<?php

namespace App\Tests\Twig\Components;

use App\Entity\DateLivraison;
use App\Entity\PointDepot;
use App\Entity\Produit;
use App\Enum\Frequence;
use App\Enum\JourSemaine;
use App\Repository\PointDepotRepository;
use App\Repository\ProduitRepository;
use App\Tests\AvecDonneesDemo;
use App\Twig\Components\CommandeForm;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Vérifie les choix proposés et les calculs du formulaire de commande, avec les données de démonstration.
 */
final class CommandeFormTest extends KernelTestCase
{
    use AvecDonneesDemo;

    private CommandeForm $form;

    protected function setUp(): void
    {
        $this->chargerDonneesDemo();

        $this->form = self::getContainer()->get(CommandeForm::class);

        // Un lundi : le résultat ne dépend pas du jour où les tests sont lancés
        $this->form->aujourdhui = new \DateTimeImmutable('2027-03-01');
    }

    public function testChoixProposes(): void
    {
        $paniers = array_map(fn (Produit $panier) => $panier->getNom(), $this->form->getPaniers());
        $depots = array_map(fn (PointDepot $depot) => $depot->getNom(), $this->form->getDepots());

        // Chaque panier apparaît une seule fois, même s'il a trois formules
        self::assertSame(['Panier simple', 'Panier familial'], array_values($paniers));

        // La cantine, dépôt professionnel, n'est pas proposée
        self::assertSame(['Boulangerie du centre', 'CE Usine Vosges', 'Mairie annexe', 'Médiathèque'], $depots);
    }

    public function testPrixMensuelNulSansPanier(): void
    {
        self::assertNull($this->form->getPrixMensuel());
    }

    // Ce test est lancé une fois par ligne de prixMensuelProvider()
    #[DataProvider('prixMensuelProvider')]
    public function testPrixMensuel(string $panier, Frequence $frequence, float $attendu): void
    {
        $this->form->panier = $this->idDuPanier($panier);
        $this->form->frequence = $frequence;

        self::assertEqualsWithDelta($attendu, $this->form->getPrixMensuel(), 0.001);
    }

    /** Chaque ligne donne un panier, une fréquence et le prix attendu par mois */
    public static function prixMensuelProvider(): iterable
    {
        yield 'panier simple chaque semaine' => ['Panier simple', Frequence::Hebdomadaire, 55.2];
        yield 'panier familial toutes les 2 semaines' => ['Panier familial', Frequence::Quinzaine, 47.4];
        yield 'panier familial chaque mois' => ['Panier familial', Frequence::Mensuelle, 23.7];
    }

    public function testCommandeComplete(): void
    {
        // Aucun choix
        self::assertFalse($this->form->isComplet());

        // Un panier seulement
        $this->form->panier = $this->idDuPanier('Panier simple');
        self::assertFalse($this->form->isComplet());

        // Un dépôt livré deux jours par semaine : il manque le jour
        $this->form->depot = $this->idDuDepot('Boulangerie du centre');
        self::assertFalse($this->form->isComplet());

        // Le jour est choisi : il manque la date
        $this->choisirJour(JourSemaine::Vendredi);
        self::assertFalse($this->form->isComplet());

        // Tout est choisi
        $this->form->livraison = '2027-03-05';
        self::assertTrue($this->form->isComplet());
    }

    // Quelle que soit la fréquence, une date est proposée chaque semaine
    #[DataProvider('frequencesProvider')]
    public function testPremieresLivraisonsProposees(Frequence $frequence): void
    {
        $this->form->frequence = $frequence;
        $this->form->depot = $this->idDuDepot('Médiathèque');
        $this->choisirJour(JourSemaine::Vendredi);

        self::assertSame(['2027-03-05', '2027-03-12', '2027-03-19', '2027-03-26'], $this->datesProposees());
    }

    public static function frequencesProvider(): iterable
    {
        yield 'chaque semaine' => [Frequence::Hebdomadaire];
        yield 'toutes les 2 semaines' => [Frequence::Quinzaine];
        yield 'chaque mois' => [Frequence::Mensuelle];
    }

    public function testDelaiDeCommande(): void
    {
        $this->form->depot = $this->idDuDepot('Médiathèque');
        $this->choisirJour(JourSemaine::Vendredi);

        // Le mercredi, on peut encore commander pour le vendredi
        $this->form->aujourdhui = new \DateTimeImmutable('2027-03-03');
        self::assertSame('2027-03-05', $this->datesProposees()[0]);

        // Le jeudi, le panier est en préparation : c'est trop tard
        $this->form->aujourdhui = new \DateTimeImmutable('2027-03-04');
        self::assertSame('2027-03-12', $this->datesProposees()[0]);
    }

    public function testLaDateChoisieDetermineLaSerie(): void
    {
        $this->form->frequence = Frequence::Mensuelle;
        $this->form->depot = $this->idDuDepot('Médiathèque');
        $this->choisirJour(JourSemaine::Vendredi);

        $series = array_map(
            fn (DateLivraison $date) => $date->getCalendrier()->getGroupeSemaine(),
            $this->form->getLivraisons(),
        );

        // 4 dates, 4 séries différentes
        sort($series);
        self::assertSame([1, 2, 3, 4], $series);
    }

    public function testJourEtDateEffacesSIlsNeSontPlusProposes(): void
    {
        $this->form->depot = $this->idDuDepot('Boulangerie du centre');
        $this->choisirJour(JourSemaine::Mercredi);
        $this->form->livraison = '2027-03-17';

        // La médiathèque n'est pas livrée le mercredi
        $this->form->depot = $this->idDuDepot('Médiathèque');
        $this->form->effacerChoixIndisponibles();

        self::assertNull($this->form->tournee);
        self::assertNull($this->form->livraison);
    }

    public function testJourEtDateGardesSIlsSontToujoursProposes(): void
    {
        $this->form->depot = $this->idDuDepot('Boulangerie du centre');
        $this->choisirJour(JourSemaine::Vendredi);
        $this->form->livraison = '2027-03-19';

        // La médiathèque est aussi livrée le vendredi, et cette date existe pour chaque fréquence
        $this->form->depot = $this->idDuDepot('Médiathèque');
        $this->form->frequence = Frequence::Mensuelle;
        $this->form->effacerChoixIndisponibles();

        self::assertSame('vendredi 14h-18h', $this->form->getArretChoisi()->getCreneau());
        self::assertSame('2027-03-19', $this->form->livraison);
    }

    public function testAucuneLivraisonApresLaFinDeLaSaison(): void
    {
        $this->form->panier = $this->idDuPanier('Panier simple');
        $this->form->depot = $this->idDuDepot('Médiathèque');
        $this->choisirJour(JourSemaine::Vendredi);
        $this->form->aujourdhui = new \DateTimeImmutable('2027-12-20');

        self::assertSame([], $this->form->getLivraisons());
        self::assertFalse($this->form->isComplet());
    }

    // Le navigateur peut envoyer n'importe quel identifiant : ces dépôts doivent être refusés
    #[DataProvider('depotsRefusesProvider')]
    public function testDepotRefuse(string $depot): void
    {
        $this->form->panier = $this->idDuPanier('Panier simple');
        $this->form->depot = $this->idDuDepot($depot);

        self::assertNull($this->form->getDepotChoisi());
        self::assertFalse($this->form->isComplet());
    }

    public static function depotsRefusesProvider(): iterable
    {
        yield 'dépôt complet' => ['Mairie annexe'];
        yield 'dépôt professionnel' => ['Cantine de l’école'];
    }

    private function choisirJour(JourSemaine $jour): void
    {
        foreach ($this->form->getArrets() as $arret) {
            if ($arret->getTournee()->getJourLivraison() === $jour) {
                $this->form->tournee = $arret->getTournee()->getId();
            }
        }
    }

    /** Les dates proposées pour la première livraison, au format année-mois-jour */
    private function datesProposees(): array
    {
        return array_map(
            fn (DateLivraison $date) => $date->getDatePrevue()->format('Y-m-d'),
            $this->form->getLivraisons(),
        );
    }

    private function idDuPanier(string $nom): int
    {
        return self::getContainer()->get(ProduitRepository::class)->findOneBy(['nom' => $nom])->getId();
    }

    private function idDuDepot(string $nom): int
    {
        return self::getContainer()->get(PointDepotRepository::class)->findOneBy(['nom' => $nom])->getId();
    }
}
