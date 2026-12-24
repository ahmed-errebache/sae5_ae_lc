<?php

namespace App\Entity;

use App\Enum\Frequence;
use App\Repository\CalendrierRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Planning des livraisons d'une tournée, pour une fréquence et une saison.
 */
#[ORM\Entity(repositoryClass: CalendrierRepository::class)]
#[ORM\UniqueConstraint(name: 'calendrier_unique', fields: ['tournee', 'saison', 'frequence', 'groupeSemaine'])]
class Calendrier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Tournee $tournee = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Saison $saison = null;

    /**
     * Les jours de livraison. Ils sont enregistrés et supprimés avec le calendrier.
     *
     * @var Collection<int, DateLivraison>
     */
    #[ORM\OneToMany(mappedBy: 'calendrier', targetEntity: DateLivraison::class, cascade: ['persist'], orphanRemoval: true)]
    #[ORM\OrderBy(['datePrevue' => 'ASC'])]
    private Collection $dates;

    #[ORM\Column(length: 20)]
    private ?Frequence $frequence = null;

    /**
     * Série de semaines : toujours 1 si la livraison a lieu chaque semaine,
     * 1 ou 2 toutes les 2 semaines, 1 à 4 chaque mois.
     * Elle évite de livrer tous les abonnés la même semaine.
     */
    #[ORM\Column]
    private int $groupeSemaine = 1;

    /** Nombre de livraisons à placer dans la saison */
    #[ORM\Column]
    private ?int $nbLivraisons = null;

    public function __construct()
    {
        $this->dates = new ArrayCollection();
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

    public function getSaison(): ?Saison
    {
        return $this->saison;
    }

    public function setSaison(Saison $saison): static
    {
        $this->saison = $saison;

        return $this;
    }

    /** @return Collection<int, DateLivraison> */
    public function getDates(): Collection
    {
        return $this->dates;
    }

    public function addDate(DateLivraison $date): static
    {
        if (!$this->dates->contains($date)) {
            $this->dates->add($date);
            $date->setCalendrier($this);
        }

        return $this;
    }

    public function removeDate(DateLivraison $date): static
    {
        $this->dates->removeElement($date);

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

    public function getGroupeSemaine(): int
    {
        return $this->groupeSemaine;
    }

    public function setGroupeSemaine(int $groupeSemaine): static
    {
        $this->groupeSemaine = $groupeSemaine;

        return $this;
    }

    public function getNbLivraisons(): ?int
    {
        return $this->nbLivraisons;
    }

    public function setNbLivraisons(int $nbLivraisons): static
    {
        $this->nbLivraisons = $nbLivraisons;

        return $this;
    }
}
