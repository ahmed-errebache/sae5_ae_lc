<?php

namespace App\Entity;

use App\Enum\Frequence;
use App\Repository\FormuleRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Offre d'abonnement : un produit et une fréquence, par exemple « Panier Simple, chaque semaine ».
 *
 * Le prix n'est pas ici : c'est celui du produit.
 */
#[ORM\Entity(repositoryClass: FormuleRepository::class)]
#[ORM\UniqueConstraint(name: 'formule_unique', fields: ['produit', 'frequence'])]
class Formule
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Produit $produit = null;

    #[ORM\Column(length: 20)]
    private ?Frequence $frequence = null;

    /** Faux si la formule n'est plus proposée */
    #[ORM\Column]
    private bool $actif = true;

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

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

    public function getFrequence(): ?Frequence
    {
        return $this->frequence;
    }

    public function setFrequence(Frequence $frequence): static
    {
        $this->frequence = $frequence;

        return $this;
    }

    public function isActif(): bool
    {
        return $this->actif;
    }

    public function setActif(bool $actif): static
    {
        $this->actif = $actif;

        return $this;
    }
}
