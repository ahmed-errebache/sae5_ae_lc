<?php

namespace App\Entity;

use App\Repository\TypePanierRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Modèle de panier proposé par le jardin, par exemple un petit ou un grand panier.
 */
#[ORM\Entity(repositoryClass: TypePanierRepository::class)]
class TypePanier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /** Valeur en euros que le contenu du panier doit atteindre */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $valeurCible = null;

    /** Faux si ce panier n'est plus proposé */
    #[ORM\Column]
    private ?bool $actif = null;

    // Lecture (get) et modification (set) des propriétés, générées par make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getValeurCible(): ?string
    {
        return $this->valeurCible;
    }

    public function setValeurCible(string $valeurCible): static
    {
        $this->valeurCible = $valeurCible;

        return $this;
    }

    public function getActif(): ?bool
    {
        return $this->actif;
    }

    public function setActif(bool $actif): static
    {
        $this->actif = $actif;

        return $this;
    }
}
