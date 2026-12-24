<?php

namespace App\Entity;

use App\Repository\CategorieClientRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Type de client défini par le jardin : particulier, AMAP, restauration collective…
 */
#[ORM\Entity(repositoryClass: CategorieClientRepository::class)]
class CategorieClient
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Jardin $jardin = null;

    #[ORM\Column(length: 255)]
    private ?string $libelle = null;

    /** Réduction sur le prix public, en pour cent (paniers solidaires) */
    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2)]
    private string $tauxRemise = '0';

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

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    public function getTauxRemise(): string
    {
        return $this->tauxRemise;
    }

    public function setTauxRemise(string $tauxRemise): static
    {
        $this->tauxRemise = $tauxRemise;

        return $this;
    }
}
