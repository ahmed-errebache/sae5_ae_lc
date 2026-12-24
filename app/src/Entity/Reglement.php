<?php

namespace App\Entity;

use App\Enum\ModeReglement;
use App\Enum\ObjetReglement;
use App\Enum\StatutReglement;
use App\Repository\ReglementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Paiement d'une personne, déjà reçu ou prévu.
 */
#[ORM\Entity(repositoryClass: ReglementRepository::class)]
class Reglement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** La personne qui paie */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Utilisateur $utilisateur = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateReglement = null;

    /** En euros */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $montant = null;

    #[ORM\Column(length: 20)]
    private ?ObjetReglement $objet = null;

    #[ORM\Column(length: 20)]
    private ?ModeReglement $mode = null;

    #[ORM\Column(length: 20)]
    private StatutReglement $statut = StatutReglement::Prevu;

    /** Numéro du chèque ou du prélèvement */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $reference = null;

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

    public function getDateReglement(): ?\DateTimeImmutable
    {
        return $this->dateReglement;
    }

    public function setDateReglement(\DateTimeImmutable $dateReglement): static
    {
        $this->dateReglement = $dateReglement;

        return $this;
    }

    public function getMontant(): ?string
    {
        return $this->montant;
    }

    public function setMontant(string $montant): static
    {
        $this->montant = $montant;

        return $this;
    }

    public function getObjet(): ?ObjetReglement
    {
        return $this->objet;
    }

    public function setObjet(ObjetReglement $objet): static
    {
        $this->objet = $objet;

        return $this;
    }

    public function getMode(): ?ModeReglement
    {
        return $this->mode;
    }

    public function setMode(ModeReglement $mode): static
    {
        $this->mode = $mode;

        return $this;
    }

    public function getStatut(): StatutReglement
    {
        return $this->statut;
    }

    public function setStatut(StatutReglement $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }
}
