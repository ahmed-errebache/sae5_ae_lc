<?php

namespace App\Entity;

use App\Repository\ArretRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Passage d'une tournée dans un point de dépôt.
 *
 * Un dépôt livré deux fois par semaine a deux arrêts, donc deux horaires de retrait.
 */
#[ORM\Entity(repositoryClass: ArretRepository::class)]
// Une tournée ne passe qu'une fois dans un même dépôt
#[ORM\UniqueConstraint(name: 'arret_unique', fields: ['tournee', 'pointDepot'])]
class Arret
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Tournee $tournee = null;

    #[ORM\ManyToOne(inversedBy: 'arrets')]
    #[ORM\JoinColumn(nullable: false)]
    private ?PointDepot $pointDepot = null;

    /** Rang de passage dans la tournée : 1 pour le premier dépôt */
    #[ORM\Column]
    private ?int $ordre = null;

    /** Heures où les clients peuvent retirer leur panier, par exemple « 16h-19h » */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $creneauxRecuperation = null;

    /** Jour et heures de retrait, par exemple « mercredi 16h-19h » */
    public function getCreneau(): string
    {
        return trim($this->tournee->getJourLivraison()->value.' '.$this->creneauxRecuperation);
    }

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTournee(): ?Tournee
    {
        return $this->tournee;
    }

    public function setTournee(Tournee $tournee): static
    {
        $this->tournee = $tournee;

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

    public function getOrdre(): ?int
    {
        return $this->ordre;
    }

    public function setOrdre(int $ordre): static
    {
        $this->ordre = $ordre;

        return $this;
    }

    public function getCreneauxRecuperation(): ?string
    {
        return $this->creneauxRecuperation;
    }

    public function setCreneauxRecuperation(?string $creneauxRecuperation): static
    {
        $this->creneauxRecuperation = $creneauxRecuperation;

        return $this;
    }
}
