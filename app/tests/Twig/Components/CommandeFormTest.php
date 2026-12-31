<?php

namespace App\Tests\Twig\Components;

use App\Entity\PointDepot;
use App\Entity\Produit;
use App\Enum\Frequence;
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

    public function testCommandeCompleteAvecPanierEtDepot(): void
    {
        // Aucun choix
        self::assertFalse($this->form->isComplet());

        // Un panier seulement
        $this->form->panier = $this->idDuPanier('Panier simple');
        self::assertFalse($this->form->isComplet());

        // Un panier et un point de dépôt
        $this->form->depot = $this->idDuDepot('Boulangerie du centre');
        self::assertTrue($this->form->isComplet());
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

    private function idDuPanier(string $nom): int
    {
        return self::getContainer()->get(ProduitRepository::class)->findOneBy(['nom' => $nom])->getId();
    }

    private function idDuDepot(string $nom): int
    {
        return self::getContainer()->get(PointDepotRepository::class)->findOneBy(['nom' => $nom])->getId();
    }
}
