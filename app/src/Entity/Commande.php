<?php

namespace App\Entity;

use App\Repository\CommandeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Commande d'un client : un abonnement, retiré dans un point de dépôt à partir d'une date.
 */
#[ORM\Entity(repositoryClass: CommandeRepository::class)]
class Commande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Le client qui commande */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    /** L'abonnement choisi */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Abonnement $abonnement = null;

    /** Le lieu où le client retire ses paniers */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?PointDepot $pointDepot = null;

    /** Date du début de l'abonnement */
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateDebut = null;

    /** État de la commande */
    #[ORM\Column(length: 20)]
    private ?string $statut = null;

    // Lecture (get) et modification (set) des propriétés, générées par make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getAbonnement(): ?Abonnement
    {
        return $this->abonnement;
    }

    public function setAbonnement(Abonnement $abonnement): static
    {
        $this->abonnement = $abonnement;

        return $this;
    }

    public function getPointDepot(): ?PointDepot
    {
        return $this->pointDepot;
    }

    public function setPointDepot(PointDepot $pointDepot): static
    {
        $this->pointDepot = $pointDepot;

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

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }
}
