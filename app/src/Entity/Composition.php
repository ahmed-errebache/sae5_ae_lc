<?php

namespace App\Entity;

use App\Enum\StatutComposition;
use App\Repository\CompositionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Contenu d'un panier pour un jour de livraison.
 *
 * Exemple : le panier Simple du mercredi 29 janvier, préparé 303 fois.
 */
#[ORM\Entity(repositoryClass: CompositionRepository::class)]
// Une seule composition par panier et par jour
#[ORM\UniqueConstraint(name: 'composition_unique', fields: ['panier', 'dateLivraison'])]
class Composition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Le panier composé : un produit de nature « lot » */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Produit $panier = null;

    /**
     * Les légumes du panier. Ils sont enregistrés et supprimés avec la composition.
     *
     * @var Collection<int, LigneComposition>
     */
    #[ORM\OneToMany(mappedBy: 'composition', targetEntity: LigneComposition::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $lignes;

    /** Recette conseillée avec ce panier (facultative) */
    #[ORM\ManyToOne]
    private ?Recette $recette = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateLivraison = null;

    /** Nombre de paniers identiques à préparer */
    #[ORM\Column]
    private ?int $nbPaniers = null;

    #[ORM\Column(length: 20)]
    private StatutComposition $statut = StatutComposition::Brouillon;

    /** Méthode de calcul utilisée, pour comparer les résultats */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $methode = null;

    /** Petit texte de présentation destiné aux clients */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $motDuPanier = null;

    public function __construct()
    {
        $this->lignes = new ArrayCollection();
    }

    /** Valeur en euros des légumes d'un panier : somme des quantités multipliées par les prix */
    public function getValeur(): float
    {
        $valeur = 0;

        foreach ($this->lignes as $ligne) {
            $valeur += $ligne->getQuantite() * $ligne->getPrixReference();
        }

        return round($valeur, 2);
    }

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPanier(): ?Produit
    {
        return $this->panier;
    }

    public function setPanier(Produit $panier): static
    {
        $this->panier = $panier;

        return $this;
    }

    /** @return Collection<int, LigneComposition> */
    public function getLignes(): Collection
    {
        return $this->lignes;
    }

    public function addLigne(LigneComposition $ligne): static
    {
        if (!$this->lignes->contains($ligne)) {
            $this->lignes->add($ligne);
            $ligne->setComposition($this);
        }

        return $this;
    }

    public function removeLigne(LigneComposition $ligne): static
    {
        $this->lignes->removeElement($ligne);

        return $this;
    }

    public function getRecette(): ?Recette
    {
        return $this->recette;
    }

    public function setRecette(?Recette $recette): static
    {
        $this->recette = $recette;

        return $this;
    }

    public function getDateLivraison(): ?\DateTimeImmutable
    {
        return $this->dateLivraison;
    }

    public function setDateLivraison(\DateTimeImmutable $dateLivraison): static
    {
        $this->dateLivraison = $dateLivraison;

        return $this;
    }

    public function getNbPaniers(): ?int
    {
        return $this->nbPaniers;
    }

    public function setNbPaniers(int $nbPaniers): static
    {
        $this->nbPaniers = $nbPaniers;

        return $this;
    }

    public function getStatut(): StatutComposition
    {
        return $this->statut;
    }

    public function setStatut(StatutComposition $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getMethode(): ?string
    {
        return $this->methode;
    }

    public function setMethode(?string $methode): static
    {
        $this->methode = $methode;

        return $this;
    }

    public function getMotDuPanier(): ?string
    {
        return $this->motDuPanier;
    }

    public function setMotDuPanier(?string $motDuPanier): static
    {
        $this->motDuPanier = $motDuPanier;

        return $this;
    }
}
