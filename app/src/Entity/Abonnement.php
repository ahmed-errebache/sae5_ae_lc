<?php

namespace App\Entity;

use App\Repository\AbonnementRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Offre proposée aux clients : un type de panier, livré à une certaine fréquence, à un certain prix.
 */
#[ORM\Entity(repositoryClass: AbonnementRepository::class)]
class Abonnement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Le type de panier livré */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TypePanier $typePanier = null;

    /** Fréquence de livraison : chaque semaine, toutes les 2 semaines ou chaque mois */
    #[ORM\Column(length: 20)]
    private ?string $frequence = null;

    /** Prix en euros */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prix = null;

    // Lecture (get) et modification (set) des propriétés, générées par make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTypePanier(): ?TypePanier
    {
        return $this->typePanier;
    }

    public function setTypePanier(TypePanier $typePanier): static
    {
        $this->typePanier = $typePanier;

        return $this;
    }

    public function getFrequence(): ?string
    {
        return $this->frequence;
    }

    public function setFrequence(string $frequence): static
    {
        $this->frequence = $frequence;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix(string $prix): static
    {
        $this->prix = $prix;

        return $this;
    }
}
