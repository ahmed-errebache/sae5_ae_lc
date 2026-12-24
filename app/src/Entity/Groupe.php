<?php

namespace App\Entity;

use App\Repository\GroupeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Profil d'un utilisateur : administrateur, salarié, chauffeur, bénévole, adhérent…
 */
#[ORM\Entity(repositoryClass: GroupeRepository::class)]
#[ORM\UniqueConstraint(name: 'groupe_unique', fields: ['nom'])]
class Groupe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    /** Droits accordés aux membres du groupe, par exemple ["ROLE_LIVRAISON"] */
    #[ORM\Column(type: Types::JSON)]
    private array $roles = [];

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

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

    public function getRoles(): array
    {
        return $this->roles;
    }

    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }
}
