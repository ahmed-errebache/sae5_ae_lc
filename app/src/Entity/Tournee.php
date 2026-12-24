<?php

namespace App\Entity;

use App\Enum\JourSemaine;
use App\Repository\TourneeRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Parcours de livraison, qui dessert plusieurs points de dépôt dans un ordre donné.
 */
#[ORM\Entity(repositoryClass: TourneeRepository::class)]
#[ORM\UniqueConstraint(name: 'tournee_unique', fields: ['jardin', 'code'])]
class Tournee
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Jardin $jardin = null;

    /** Code court choisi par le jardin, par exemple « Me » pour le mercredi */
    #[ORM\Column(length: 20)]
    private ?string $code = null;

    #[ORM\Column(length: 255)]
    private ?string $libelle = null;

    #[ORM\Column(length: 20)]
    private ?JourSemaine $jourPreparation = null;

    #[ORM\Column(length: 20)]
    private ?JourSemaine $jourLivraison = null;

    /** Couleur dans les listes, par exemple « #2c6a42 » */
    #[ORM\Column(length: 7, nullable: true)]
    private ?string $couleur = null;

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

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;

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

    public function getJourPreparation(): ?JourSemaine
    {
        return $this->jourPreparation;
    }

    public function setJourPreparation(JourSemaine $jourPreparation): static
    {
        $this->jourPreparation = $jourPreparation;

        return $this;
    }

    public function getJourLivraison(): ?JourSemaine
    {
        return $this->jourLivraison;
    }

    public function setJourLivraison(JourSemaine $jourLivraison): static
    {
        $this->jourLivraison = $jourLivraison;

        return $this;
    }

    public function getCouleur(): ?string
    {
        return $this->couleur;
    }

    public function setCouleur(?string $couleur): static
    {
        $this->couleur = $couleur;

        return $this;
    }
}
