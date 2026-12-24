<?php

namespace App\Entity;

use App\Repository\LigneCompositionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Un légume dans une composition, avec sa quantité (association « contenir » du MCD).
 */
#[ORM\Entity(repositoryClass: LigneCompositionRepository::class)]
// Un légume n'apparaît qu'une fois par composition
#[ORM\UniqueConstraint(name: 'ligne_composition_unique', fields: ['composition', 'produit'])]
class LigneComposition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'lignes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Composition $composition = null;

    /** Le légume */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Produit $produit = null;

    /** Quantité dans un seul panier, dans l'unité du produit */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 3)]
    private ?string $quantite = null;

    /** Prix du légume au moment du calcul : la valeur du panier reste juste si le prix change */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prixReference = null;

    /** Vrai si le légume est à présenter aux clients (saison, recette) */
    #[ORM\Column]
    private bool $misEnAvant = false;

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getComposition(): ?Composition
    {
        return $this->composition;
    }

    public function setComposition(Composition $composition): static
    {
        $this->composition = $composition;

        return $this;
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

    public function getQuantite(): ?string
    {
        return $this->quantite;
    }

    public function setQuantite(string $quantite): static
    {
        $this->quantite = $quantite;

        return $this;
    }

    public function getPrixReference(): ?string
    {
        return $this->prixReference;
    }

    public function setPrixReference(string $prixReference): static
    {
        $this->prixReference = $prixReference;

        return $this;
    }

    public function isMisEnAvant(): bool
    {
        return $this->misEnAvant;
    }

    public function setMisEnAvant(bool $misEnAvant): static
    {
        $this->misEnAvant = $misEnAvant;

        return $this;
    }
}
