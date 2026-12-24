<?php

namespace App\Entity;

use App\Enum\NatureProduit;
use App\Enum\Unite;
use App\Repository\ProduitRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Tout ce que le jardin peut vendre : un légume, un panier, un objet.
 *
 * Un panier est un produit de nature « lot ». Son contenu change à chaque livraison : voir Composition.
 */
#[ORM\Entity(repositoryClass: ProduitRepository::class)]
class Produit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Jardin $jardin = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 20)]
    private ?NatureProduit $nature = null;

    #[ORM\Column(length: 20)]
    private ?Unite $unite = null;

    /** En euros : prix de référence d'une unité pour un légume, prix de vente pour un panier */
    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prix = null;

    /** Marge souhaitée en pour cent, par exemple 40. Seulement pour un panier. */
    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    private ?string $marge = null;

    /** Faux si le produit n'est pas issu de l'agriculture biologique */
    #[ORM\Column]
    private bool $bio = true;

    /** Provenance, par exemple « Vosges » ou « Italie » */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $origine = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    /** Chemin de l'image */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    /** Faux si le produit n'est plus vendu */
    #[ORM\Column]
    private bool $actif = true;

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getJardin(): ?Jardin
    {
        return $this->jardin;
    }

    public function setJardin(Jardin $jardin): static
    {
        $this->jardin = $jardin;

        return $this;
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

    public function getNature(): ?NatureProduit
    {
        return $this->nature;
    }

    public function setNature(NatureProduit $nature): static
    {
        $this->nature = $nature;

        return $this;
    }

    public function getUnite(): ?Unite
    {
        return $this->unite;
    }

    public function setUnite(Unite $unite): static
    {
        $this->unite = $unite;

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

    public function getMarge(): ?string
    {
        return $this->marge;
    }

    public function setMarge(?string $marge): static
    {
        $this->marge = $marge;

        return $this;
    }

    public function isBio(): bool
    {
        return $this->bio;
    }

    public function setBio(bool $bio): static
    {
        $this->bio = $bio;

        return $this;
    }

    public function getOrigine(): ?string
    {
        return $this->origine;
    }

    public function setOrigine(?string $origine): static
    {
        $this->origine = $origine;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): static
    {
        $this->photo = $photo;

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
