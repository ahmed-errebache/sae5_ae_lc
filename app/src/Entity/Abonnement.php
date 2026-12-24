<?php

namespace App\Entity;

use App\Enum\StatutAbonnement;
use App\Repository\AbonnementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Abonnement souscrit par une personne : une formule, pour une période.
 *
 * Le lieu de retrait est sur chaque livraison, car il peut changer d'une fois à l'autre.
 */
#[ORM\Entity(repositoryClass: AbonnementRepository::class)]
class Abonnement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** La personne abonnée */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Formule $formule = null;

    /**
     * Les paniers à recevoir. Ils sont enregistrés avec l'abonnement.
     *
     * @var Collection<int, Livraison>
     */
    #[ORM\OneToMany(mappedBy: 'abonnement', targetEntity: Livraison::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $livraisons;

    /** Date de la première livraison */
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateDebut = null;

    /** Au plus tard, la fin de la saison */
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateFin = null;

    /** Série de semaines suivie : voir Calendrier */
    #[ORM\Column]
    private int $groupeSemaine = 1;

    /** Nombre de livraisons prévues à la souscription */
    #[ORM\Column]
    private ?int $nbLivraisons = null;

    /** Prix d'une livraison au moment de la souscription : il ne change pas si le tarif évolue */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prixUnitaire = null;

    #[ORM\Column(length: 20)]
    private StatutAbonnement $statut = StatutAbonnement::EnAttente;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateResiliation = null;

    /** Date de souscription */
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private \DateTimeImmutable $creeLe;

    public function __construct()
    {
        $this->livraisons = new ArrayCollection();
        $this->creeLe = new \DateTimeImmutable();
    }

    /** Prix en euros de tout l'abonnement */
    public function getMontantTotal(): float
    {
        return round($this->nbLivraisons * $this->prixUnitaire, 2);
    }

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(Utilisateur $utilisateur): static
    {
        $this->utilisateur = $utilisateur;

        return $this;
    }

    public function getFormule(): ?Formule
    {
        return $this->formule;
    }

    public function setFormule(Formule $formule): static
    {
        $this->formule = $formule;

        return $this;
    }

    /** @return Collection<int, Livraison> */
    public function getLivraisons(): Collection
    {
        return $this->livraisons;
    }

    public function addLivraison(Livraison $livraison): static
    {
        if (!$this->livraisons->contains($livraison)) {
            $this->livraisons->add($livraison);
            $livraison->setAbonnement($this);
        }

        return $this;
    }

    public function removeLivraison(Livraison $livraison): static
    {
        $this->livraisons->removeElement($livraison);

        return $this;
    }

    public function getDateDebut(): ?\DateTimeImmutable
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTimeImmutable $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeImmutable
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTimeImmutable $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getGroupeSemaine(): int
    {
        return $this->groupeSemaine;
    }

    public function setGroupeSemaine(int $groupeSemaine): static
    {
        $this->groupeSemaine = $groupeSemaine;

        return $this;
    }

    public function getNbLivraisons(): ?int
    {
        return $this->nbLivraisons;
    }

    public function setNbLivraisons(int $nbLivraisons): static
    {
        $this->nbLivraisons = $nbLivraisons;

        return $this;
    }

    public function getPrixUnitaire(): ?string
    {
        return $this->prixUnitaire;
    }

    public function setPrixUnitaire(string $prixUnitaire): static
    {
        $this->prixUnitaire = $prixUnitaire;

        return $this;
    }

    public function getStatut(): StatutAbonnement
    {
        return $this->statut;
    }

    public function setStatut(StatutAbonnement $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateResiliation(): ?\DateTimeImmutable
    {
        return $this->dateResiliation;
    }

    public function setDateResiliation(?\DateTimeImmutable $dateResiliation): static
    {
        $this->dateResiliation = $dateResiliation;

        return $this;
    }

    public function getCreeLe(): \DateTimeImmutable
    {
        return $this->creeLe;
    }

    public function setCreeLe(\DateTimeImmutable $creeLe): static
    {
        $this->creeLe = $creeLe;

        return $this;
    }
}
