<?php

namespace App\Command;

use App\Entity\Arret;
use App\Entity\Calendrier;
use App\Entity\DateLivraison;
use App\Entity\Fermeture;
use App\Entity\Formule;
use App\Entity\Jardin;
use App\Entity\PointDepot;
use App\Entity\Produit;
use App\Entity\Saison;
use App\Entity\Tournee;
use App\Entity\Utilisateur;
use App\Enum\CategorieDepot;
use App\Enum\Frequence;
use App\Enum\JourSemaine;
use App\Enum\NatureProduit;
use App\Enum\TypeFermeture;
use App\Enum\Unite;
use App\Repository\JardinRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

/**
 * Remplit une base vide avec des données de démonstration : php bin/console app:demo
 *
 * persist() prépare l'enregistrement d'un objet ; flush() enregistre ensuite tout en une seule fois.
 * En cas d'erreur, rien n'est donc enregistré à moitié.
 */
#[AsCommand(name: 'app:demo', description: 'Remplit une base vide avec des données de démonstration')]
final class DemoCommand
{
    /** Code du dépôt réservé. Il est public : il sert seulement à essayer l'application. */
    public const CODE_DEPOT_RESERVE = 'COCAGNE';

    /** Seul jour férié de 2027 qui tombe un jour de livraison (un mercredi) */
    private const JOUR_FERIE = '2027-07-14';

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly JardinRepository $jardins,
    ) {
    }

    public function __invoke(SymfonyStyle $io): int
    {
        // La commande peut être relancée sans créer de doublons
        if ($this->jardins->count() > 0) {
            $io->warning('La base contient déjà des données : rien n’a été ajouté.');

            return Command::SUCCESS;
        }

        $jardin = $this->creerJardin();

        $this->creerAdherent($jardin);
        $this->creerPaniers($jardin);

        $saison = $this->creerSaison($jardin);

        $mercredi = $this->creerTournee($jardin, 'Me', 'Tournée du mercredi', JourSemaine::Mardi, JourSemaine::Mercredi);
        $vendredi = $this->creerTournee($jardin, 'Ve', 'Tournée du vendredi', JourSemaine::Jeudi, JourSemaine::Vendredi);

        // Première livraison de la saison pour chaque tournée
        $this->creerCalendriers($saison, $mercredi, new \DateTimeImmutable('2027-01-06'));
        $this->creerCalendriers($saison, $vendredi, new \DateTimeImmutable('2027-01-08'));

        $this->creerDepots($jardin, $mercredi, $vendredi);

        $this->entityManager->flush();

        $io->success('Données de démonstration enregistrées.');
        $io->text('Code du dépôt réservé : '.self::CODE_DEPOT_RESERVE);

        return Command::SUCCESS;
    }

    private function creerJardin(): Jardin
    {
        $jardin = (new Jardin())
            ->setNomCommercial('Jardin de Cocagne (démo)')
            ->setAdresse('1 chemin des Maraîchers')
            ->setCodePostal('88100')
            ->setVille('Saint-Dié-des-Vosges')
            ->setLatitude('48.299000')
            ->setLongitude('6.960000');

        $this->entityManager->persist($jardin);

        return $jardin;
    }

    /** La personne qui commande : l'application n'a pas de page de connexion */
    private function creerAdherent(Jardin $jardin): void
    {
        $adherent = (new Utilisateur())
            ->setJardin($jardin)
            ->setPrenom('Camille')
            ->setNom('Martin')
            ->setEmail('camille.martin@example.org');

        $this->entityManager->persist($adherent);
    }

    /** Les deux paniers de légumes, chacun proposé aux trois fréquences (cahier des charges § 8 et § 9.2) */
    private function creerPaniers(Jardin $jardin): void
    {
        $prixParPanier = [
            'Panier simple' => '13.80',
            'Panier familial' => '23.70',
        ];

        foreach ($prixParPanier as $nom => $prix) {
            $panier = (new Produit())
                ->setJardin($jardin)
                ->setNom($nom)
                ->setNature(NatureProduit::Lot)
                ->setUnite(Unite::Piece)
                ->setPrix($prix)
                ->setMarge('40');

            $this->entityManager->persist($panier);

            foreach (Frequence::cases() as $frequence) {
                $formule = (new Formule())
                    ->setProduit($panier)
                    ->setFrequence($frequence);

                $this->entityManager->persist($formule);
            }
        }
    }

    /** 50 semaines de livraison : comme au jardin de Thaon, rien n'est livré pendant les fêtes de fin d'année */
    private function creerSaison(Jardin $jardin): Saison
    {
        $saison = (new Saison())
            ->setJardin($jardin)
            ->setLibelle('Saison 2027')
            ->setDateDebut(new \DateTimeImmutable('2027-01-04'))
            ->setDateFin(new \DateTimeImmutable('2027-12-17'));

        $jourFerie = (new Fermeture())
            ->setSaison($saison)
            ->setType(TypeFermeture::JourFerie)
            ->setLibelle('Fête nationale')
            ->setDateDebut(new \DateTimeImmutable(self::JOUR_FERIE))
            ->setDateFin(new \DateTimeImmutable(self::JOUR_FERIE));

        $this->entityManager->persist($saison);
        $this->entityManager->persist($jourFerie);

        return $saison;
    }

    private function creerTournee(
        Jardin $jardin,
        string $code,
        string $libelle,
        JourSemaine $preparation,
        JourSemaine $livraison,
    ): Tournee {
        $tournee = (new Tournee())
            ->setJardin($jardin)
            ->setCode($code)
            ->setLibelle($libelle)
            ->setJourPreparation($preparation)
            ->setJourLivraison($livraison);

        $this->entityManager->persist($tournee);

        return $tournee;
    }

    /**
     * Les jours de livraison d'une tournée, pour chaque fréquence.
     *
     * Une livraison toutes les 2 semaines donne 2 séries (semaines 1, 3, 5… et 2, 4, 6…).
     * Une livraison par mois en donne 4. Les abonnés sont ainsi répartis sur toutes les semaines.
     */
    private function creerCalendriers(Saison $saison, Tournee $tournee, \DateTimeImmutable $premierJour): void
    {
        foreach (Frequence::cases() as $frequence) {
            // Nombre de semaines entre deux livraisons, donc aussi nombre de séries
            $intervalle = match ($frequence) {
                Frequence::Hebdomadaire => 1,
                Frequence::Quinzaine => 2,
                Frequence::Mensuelle => 4,
            };

            for ($serie = 1; $serie <= $intervalle; ++$serie) {
                $calendrier = (new Calendrier())
                    ->setSaison($saison)
                    ->setTournee($tournee)
                    ->setFrequence($frequence)
                    ->setGroupeSemaine($serie);

                // La série 2 commence une semaine après la série 1, et ainsi de suite
                $jour = $premierJour->modify('+'.($serie - 1).' weeks');

                while ($jour <= $saison->getDateFin()) {
                    $calendrier->addDate($this->creerDate($jour));
                    $jour = $jour->modify('+'.$intervalle.' weeks');
                }

                $calendrier->setNbLivraisons($calendrier->getDates()->count());

                $this->entityManager->persist($calendrier);
            }
        }
    }

    /** Un jour de livraison, décalé au lendemain s'il est férié (cahier des charges § 2.2) */
    private function creerDate(\DateTimeImmutable $jour): DateLivraison
    {
        $date = (new DateLivraison())->setDatePrevue($jour);

        if ($jour->format('Y-m-d') === self::JOUR_FERIE) {
            $date
                ->setDatePrevue($jour->modify('+1 day'))
                ->setDateInitiale($jour);
        }

        return $date;
    }

    /** Un dépôt pour chaque cas du cahier des charges (§ 3) */
    private function creerDepots(Jardin $jardin, Tournee $mercredi, Tournee $vendredi): void
    {
        // Ouvert à tous, livré deux fois par semaine : le client choisit son jour
        $boulangerie = $this->creerDepot($jardin, 'Boulangerie du centre', '12 rue Thiers', '48.284800', '6.949700')
            ->setCategorie(CategorieDepot::Public)
            ->setCapaciteMax(20);

        // Aucune place : affiché « complet »
        $mairie = $this->creerDepot($jardin, 'Mairie annexe', '3 place de la Mairie', '48.278000', '6.938000')
            ->setCategorie(CategorieDepot::Public)
            ->setCapaciteMax(0);

        $mediatheque = $this->creerDepot($jardin, 'Médiathèque', '8 rue des Livres', '48.290500', '6.942500')
            ->setCategorie(CategorieDepot::Public)
            ->setCapaciteMax(15);

        // Réservé : un code est demandé pour le choisir
        $usine = $this->creerDepot($jardin, 'CE Usine Vosges', '25 rue de l’Industrie', '48.270500', '6.965500')
            ->setCategorie(CategorieDepot::Reserve)
            ->setMentionReservation('Réservé aux salariés de l’entreprise')
            ->setCodeAcces(password_hash(self::CODE_DEPOT_RESERVE, PASSWORD_DEFAULT))
            ->setCapaciteMax(8);

        // Professionnel : jamais montré au public
        $cantine = $this->creerDepot($jardin, 'Cantine de l’école', '5 rue de l’École', '48.282000', '6.956000')
            ->setCategorie(CategorieDepot::Professionnel)
            ->setCapaciteMax(5);

        // Les passages des tournées, dans l'ordre de livraison
        $this->creerArret($mercredi, $cantine, 1, '8h-9h');
        $this->creerArret($mercredi, $boulangerie, 2, '16h-19h');
        $this->creerArret($mercredi, $mairie, 3, '17h-19h');

        $this->creerArret($vendredi, $usine, 1, '12h-14h');
        $this->creerArret($vendredi, $mediatheque, 2, '14h-18h');
        $this->creerArret($vendredi, $boulangerie, 3, '16h-19h');
    }

    private function creerDepot(
        Jardin $jardin,
        string $nom,
        string $adresse,
        string $latitude,
        string $longitude,
    ): PointDepot {
        $depot = (new PointDepot())
            ->setJardin($jardin)
            ->setNom($nom)
            ->setAdresse($adresse)
            ->setCodePostal('88100')
            ->setVille('Saint-Dié-des-Vosges')
            ->setLatitude($latitude)
            ->setLongitude($longitude);

        $this->entityManager->persist($depot);

        return $depot;
    }

    private function creerArret(Tournee $tournee, PointDepot $depot, int $ordre, string $horaires): void
    {
        $arret = (new Arret())
            ->setTournee($tournee)
            ->setPointDepot($depot)
            ->setOrdre($ordre)
            ->setCreneauxRecuperation($horaires);

        $this->entityManager->persist($arret);
    }
}
