<?php

namespace App\Twig\Components;

use App\Entity\Arret;
use App\Entity\DateLivraison;
use App\Entity\Formule;
use App\Entity\PointDepot;
use App\Entity\Produit;
use App\Enum\Frequence;
use App\Repository\DateLivraisonRepository;
use App\Repository\FormuleRepository;
use App\Repository\PointDepotRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\Attribute\PreReRender;
use Symfony\UX\LiveComponent\DefaultActionTrait;

/**
 * Formulaire de commande, mis à jour à chaque choix sans recharger la page (Live Component).
 *
 * À chaque choix, le navigateur envoie les valeurs au serveur. Symfony remplit les propriétés
 * ci-dessous, puis renvoie le HTML du template components/CommandeForm.html.twig recalculé.
 */
#[AsLiveComponent]
final class CommandeForm
{
    // Obligatoire dans un Live Component : permet au serveur de renvoyer le formulaire à jour
    use DefaultActionTrait;

    /** Le panier est préparé la veille de la livraison : il faut commander au moins 2 jours avant */
    private const string DELAI = '+2 days';

    // ------------------------------------------------------------------
    // Choix du client
    // LiveProp garde la valeur entre deux mises à jour ;
    // writable: true autorise le formulaire à la modifier.
    // ------------------------------------------------------------------

    /** Identifiant du panier choisi, null tant que rien n'est choisi */
    #[LiveProp(writable: true)]
    public ?int $panier = null;

    #[LiveProp(writable: true)]
    public Frequence $frequence = Frequence::Hebdomadaire;

    /** Identifiant du point de dépôt choisi, null tant que rien n'est choisi */
    #[LiveProp(writable: true)]
    public ?int $depot = null;

    /** Identifiant de la tournée choisie, c'est-à-dire du jour de retrait. Une tournée dessert plusieurs dépôts. */
    #[LiveProp(writable: true)]
    public ?int $tournee = null;

    /** Date choisie pour la première livraison, au format année-mois-jour */
    #[LiveProp(writable: true)]
    public ?string $livraison = null;

    /** Sans LiveProp, le navigateur ne peut pas la changer. Les tests, eux, choisissent leur date. */
    public \DateTimeImmutable $aujourdhui;

    public function __construct(
        private readonly FormuleRepository $formuleRepository,
        private readonly PointDepotRepository $pointDepotRepository,
        private readonly DateLivraisonRepository $dateLivraisonRepository,
    ) {
        $this->aujourdhui = new \DateTimeImmutable('today');
    }

    /**
     * Appelée après chaque choix, avant de recalculer l'affichage.
     *
     * Changer de dépôt ou de jour change les choix suivants. Le jour et la date sont gardés s'ils sont
     * toujours proposés. Sinon ils sont effacés, et c'est au client de choisir de nouveau.
     */
    #[PreReRender]
    public function effacerChoixIndisponibles(): void
    {
        if ($this->getArretChoisi() === null) {
            $this->tournee = null;
        }

        if ($this->getLivraisonChoisie() === null) {
            $this->livraison = null;
        }
    }

    // ------------------------------------------------------------------
    // Valeurs proposées, lues dans la base
    // ------------------------------------------------------------------

    /**
     * Les paniers qui ont au moins une formule. Plusieurs formules ont le même panier :
     * le ranger sous son identifiant évite de le répéter.
     *
     * @return Produit[]
     */
    public function getPaniers(): array
    {
        $paniers = [];

        foreach ($this->formuleRepository->findProposees() as $formule) {
            $panier = $formule->getProduit();
            $paniers[$panier->getId()] = $panier;
        }

        return $paniers;
    }

    /** @return Frequence[] */
    public function getFrequences(): array
    {
        return Frequence::cases();
    }

    /** @return PointDepot[] */
    public function getDepots(): array
    {
        return $this->pointDepotRepository->findPourLePublic();
    }

    /**
     * Les jours de retrait du dépôt choisi : un arrêt par tournée qui le dessert.
     *
     * @return Arret[]
     */
    public function getArrets(): array
    {
        return $this->getDepotChoisi()?->getArrets()->toArray() ?? [];
    }

    /**
     * Les dates proposées pour la première livraison, selon le jour de retrait et la fréquence.
     *
     * @return DateLivraison[]
     */
    public function getLivraisons(): array
    {
        $arret = $this->getArretChoisi();

        if ($arret === null) {
            return [];
        }

        return $this->dateLivraisonRepository->findProchaines(
            $arret->getTournee(),
            $this->frequence,
            $this->aujourdhui->modify(self::DELAI),
        );
    }

    // ------------------------------------------------------------------
    // Valeurs trouvées à partir des choix
    //
    // Les identifiants viennent du navigateur, où ils peuvent être modifiés :
    // ils sont donc toujours cherchés parmi les valeurs proposées.
    // ------------------------------------------------------------------

    /** La formule qui correspond au panier et à la fréquence, null si elle n'est pas proposée */
    public function getFormule(): ?Formule
    {
        foreach ($this->formuleRepository->findProposees() as $formule) {
            if ($formule->getProduit()->getId() === $this->panier && $formule->getFrequence() === $this->frequence) {
                return $formule;
            }
        }

        return null;
    }

    /** Le point de dépôt choisi, null s'il n'est pas proposé ou s'il est complet */
    public function getDepotChoisi(): ?PointDepot
    {
        foreach ($this->getDepots() as $depot) {
            if ($depot->getId() === $this->depot && !$depot->isComplet()) {
                return $depot;
            }
        }

        return null;
    }

    /** Le jour de retrait choisi, null s'il n'est pas proposé dans ce dépôt */
    public function getArretChoisi(): ?Arret
    {
        foreach ($this->getArrets() as $arret) {
            if ($arret->getTournee()->getId() === $this->tournee) {
                return $arret;
            }
        }

        return null;
    }

    /** La première livraison choisie, null si cette date n'est pas proposée */
    public function getLivraisonChoisie(): ?DateLivraison
    {
        foreach ($this->getLivraisons() as $livraison) {
            if ($livraison->getDatePrevue()->format('Y-m-d') === $this->livraison) {
                return $livraison;
            }
        }

        return null;
    }

    /** Prix par mois en euros, null tant qu'aucun panier n'est choisi */
    public function getPrixMensuel(): ?float
    {
        $formule = $this->getFormule();

        if ($formule === null) {
            return null;
        }

        $livraisonsParMois = match ($this->frequence) {
            Frequence::Hebdomadaire => 4,
            Frequence::Quinzaine => 2,
            Frequence::Mensuelle => 1,
        };

        return $formule->getProduit()->getPrix() * $livraisonsParMois;
    }

    /** Vrai si la commande peut être validée. Une livraison n'est choisie que si le dépôt et le jour le sont. */
    public function isComplet(): bool
    {
        return $this->getFormule() !== null && $this->getLivraisonChoisie() !== null;
    }
}
