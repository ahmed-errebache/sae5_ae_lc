<?php

namespace App\Entity;

use App\Enum\CategorieDepot;
use App\Repository\PointDepotRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Lieu où les clients viennent chercher leur panier.
 *
 * Ses jours de livraison viennent des tournées qui le desservent : voir Arret.
 */
#[ORM\Entity(repositoryClass: PointDepotRepository::class)]
class PointDepot
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Jardin $jardin = null;

    /** Pour un dépôt professionnel : les clients qui peuvent l'utiliser */
    #[ORM\ManyToOne]
    private ?CategorieClient $categorieClient = null;

    /**
     * Un arrêt par tournée qui passe ici
     *
     * @var Collection<int, Arret>
     */
    #[ORM\OneToMany(mappedBy: 'pointDepot', targetEntity: Arret::class)]
    private Collection $arrets;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column(length: 10)]
    private ?string $codePostal = null;

    #[ORM\Column(length: 255)]
    private ?string $ville = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telephone = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $siteWeb = null;

    /** Personne à contacter sur place */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $referentNom = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $referentEmail = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $referentTelephone = null;

    #[ORM\Column(length: 20)]
    private ?CategorieDepot $categorie = null;

    /** Texte affiché pour un dépôt réservé, par exemple « Réservé aux salariés de l'entreprise » */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mentionReservation = null;

    /** Code demandé pour choisir un dépôt réservé. Toujours haché avec password_hash(), jamais en clair. */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codeAcces = null;

    /** Nombre maximum d'abonnements : le dépôt est ensuite complet */
    #[ORM\Column]
    private ?int $capaciteMax = null;

    /** Heure de passage du livreur (information interne) */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $creneauLivraison = null;

    /** Texte affiché aux clients */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $presentation = null;

    /** Chemin de l'image */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $photo = null;

    /** Notes internes */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $commentaire = null;

    /** Position sur la carte. Vide : le lieu n'apparaît pas sur la carte. */
    #[ORM\Column(type: Types::DECIMAL, precision: 9, scale: 6, nullable: true)]
    private ?string $latitude = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 9, scale: 6, nullable: true)]
    private ?string $longitude = null;

    public function __construct()
    {
        $this->arrets = new ArrayCollection();
    }

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

    /** Jours et heures de retrait, par exemple « Mercredi 16h-19h, vendredi 16h-19h » */
    public function getCreneaux(): string
    {
        $creneaux = [];

        foreach ($this->arrets as $arret) {
            $jour = $arret->getTournee()->getJourLivraison()->value;
            $creneaux[] = trim($jour.' '.$arret->getCreneauxRecuperation());
        }

        return ucfirst(implode(', ', $creneaux));
    }

    /** Vrai s'il ne reste aucune place. Les abonnements seront décomptés quand les commandes seront enregistrées. */
    public function isComplet(): bool
    {
        return $this->capaciteMax === 0;
    }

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

    public function getCategorieClient(): ?CategorieClient
    {
        return $this->categorieClient;
    }

    public function setCategorieClient(?CategorieClient $categorieClient): static
    {
        $this->categorieClient = $categorieClient;

        return $this;
    }

    /** @return Collection<int, Arret> */
    public function getArrets(): Collection
    {
        return $this->arrets;
    }

    public function addArret(Arret $arret): static
    {
        if (!$this->arrets->contains($arret)) {
            $this->arrets->add($arret);
            $arret->setPointDepot($this);
        }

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

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(string $codePostal): static
    {
        $this->codePostal = $codePostal;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getSiteWeb(): ?string
    {
        return $this->siteWeb;
    }

    public function setSiteWeb(?string $siteWeb): static
    {
        $this->siteWeb = $siteWeb;

        return $this;
    }

    public function getReferentNom(): ?string
    {
        return $this->referentNom;
    }

    public function setReferentNom(?string $referentNom): static
    {
        $this->referentNom = $referentNom;

        return $this;
    }

    public function getReferentEmail(): ?string
    {
        return $this->referentEmail;
    }

    public function setReferentEmail(?string $referentEmail): static
    {
        $this->referentEmail = $referentEmail;

        return $this;
    }

    public function getReferentTelephone(): ?string
    {
        return $this->referentTelephone;
    }

    public function setReferentTelephone(?string $referentTelephone): static
    {
        $this->referentTelephone = $referentTelephone;

        return $this;
    }

    public function getCategorie(): ?CategorieDepot
    {
        return $this->categorie;
    }

    public function setCategorie(CategorieDepot $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }

    public function getMentionReservation(): ?string
    {
        return $this->mentionReservation;
    }

    public function setMentionReservation(?string $mentionReservation): static
    {
        $this->mentionReservation = $mentionReservation;

        return $this;
    }

    public function getCodeAcces(): ?string
    {
        return $this->codeAcces;
    }

    public function setCodeAcces(?string $codeAcces): static
    {
        $this->codeAcces = $codeAcces;

        return $this;
    }

    public function getCapaciteMax(): ?int
    {
        return $this->capaciteMax;
    }

    public function setCapaciteMax(int $capaciteMax): static
    {
        $this->capaciteMax = $capaciteMax;

        return $this;
    }

    public function getCreneauLivraison(): ?string
    {
        return $this->creneauLivraison;
    }

    public function setCreneauLivraison(?string $creneauLivraison): static
    {
        $this->creneauLivraison = $creneauLivraison;

        return $this;
    }

    public function getPresentation(): ?string
    {
        return $this->presentation;
    }

    public function setPresentation(?string $presentation): static
    {
        $this->presentation = $presentation;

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

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): static
    {
        $this->commentaire = $commentaire;

        return $this;
    }

    public function getLatitude(): ?string
    {
        return $this->latitude;
    }

    public function setLatitude(?string $latitude): static
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?string
    {
        return $this->longitude;
    }

    public function setLongitude(?string $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }
}
