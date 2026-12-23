<?php

namespace App\Entity;

use App\Repository\StockRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Quantité d'un produit disponible pour un mois donné.
 */
#[ORM\Entity(repositoryClass: StockRepository::class)]
class Stock
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Le produit concerné. Un même produit peut avoir plusieurs stocks, un par mois. */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Produit $produit = null;

    /** Le mois concerné, enregistré comme une date */
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $mois = null;

    /** Quantité disponible, dans l'unité du produit */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 3)]
    private ?string $quantite = null;

    // Lecture (get) et modification (set) des propriétés, générées par make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProduit(): ?Produit
    {
        return $this->produit;
    }

    public function setProduit(Produit $produit): static
    {
        $this->produit = $produit;

        return $this;
    }

    public function getMois(): ?\DateTimeImmutable
    {
        return $this->mois;
    }

    public function setMois(\DateTimeImmutable $mois): static
    {
        $this->mois = $mois;

        return $this;
    }

    public function getQuantite(): ?string
    {
        return $this->quantite;
    }

    public function setQuantite(string $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }
}
