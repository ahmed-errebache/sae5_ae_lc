<?php

namespace App\Entity;

use App\Enum\Civilite;
use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Toute personne connue du jardin : adhérent, client, salarié, chauffeur, bénévole.
 *
 * Il n'y a qu'une fiche par personne : ses groupes disent ce qu'elle fait et ce qu'elle a le droit de faire.
 */
#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
// Une adresse e-mail ne sert qu'une fois par jardin
#[ORM\UniqueConstraint(name: 'utilisateur_unique', fields: ['jardin', 'email'])]
class Utilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Jardin $jardin = null;

    /** Facultative : elle adapte les offres et les tarifs */
    #[ORM\ManyToOne]
    private ?CategorieClient $categorieClient = null;

    /**
     * Une personne peut avoir plusieurs groupes, par exemple bénévole et adhérent
     *
     * @var Collection<int, Groupe>
     */
    #[ORM\ManyToMany(targetEntity: Groupe::class)]
    private Collection $groupes;

    #[ORM\Column(length: 20, nullable: true)]
    private ?Civilite $civilite = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    /** Nom de la structure, si c'est une école ou une entreprise */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $raisonSociale = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telephone = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telephone2 = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresse = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $codePostal = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ville = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateNaissance = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $profession = null;

    /** Toujours haché avec password_hash(), jamais en clair. Prévu, mais aucune page ne s'en sert. */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $motDePasse = null;

    /** Accepte de recevoir des SMS */
    #[ORM\Column]
    private bool $accepteSms = false;

    /** Accepte de recevoir des e-mails */
    #[ORM\Column]
    private bool $accepteEmail = false;

    /** Vrai pour un client professionnel, qui n'a pas à adhérer à l'association */
    #[ORM\Column]
    private bool $dispenseAdhesion = false;

    /** Compte bancaire, pour un prélèvement */
    #[ORM\Column(length: 34, nullable: true)]
    private ?string $iban = null;

    /** Code de la banque */
    #[ORM\Column(length: 11, nullable: true)]
    private ?string $bic = null;

    /** Date de création de la fiche */
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private \DateTimeImmutable $creeLe;

    public function __construct()
    {
        $this->groupes = new ArrayCollection();
        $this->creeLe = new \DateTimeImmutable();
    }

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

    public function getCategorieClient(): ?CategorieClient
    {
        return $this->categorieClient;
    }

    public function setCategorieClient(?CategorieClient $categorieClient): static
    {
        $this->categorieClient = $categorieClient;

        return $this;
    }

    /** @return Collection<int, Groupe> */
    public function getGroupes(): Collection
    {
        return $this->groupes;
    }

    public function addGroupe(Groupe $groupe): static
    {
        if (!$this->groupes->contains($groupe)) {
            $this->groupes->add($groupe);
        }

        return $this;
    }

    public function removeGroupe(Groupe $groupe): static
    {
        $this->groupes->removeElement($groupe);

        return $this;
    }

    public function getCivilite(): ?Civilite
    {
        return $this->civilite;
    }

    public function setCivilite(?Civilite $civilite): static
    {
        $this->civilite = $civilite;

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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getRaisonSociale(): ?string
    {
        return $this->raisonSociale;
    }

    public function setRaisonSociale(?string $raisonSociale): static
    {
        $this->raisonSociale = $raisonSociale;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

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

    public function getTelephone2(): ?string
    {
        return $this->telephone2;
    }

    public function setTelephone2(?string $telephone2): static
    {
        $this->telephone2 = $telephone2;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(?string $codePostal): static
    {
        $this->codePostal = $codePostal;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(?string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getDateNaissance(): ?\DateTimeImmutable
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(?\DateTimeImmutable $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    public function getProfession(): ?string
    {
        return $this->profession;
    }

    public function setProfession(?string $profession): static
    {
        $this->profession = $profession;

        return $this;
    }

    public function getMotDePasse(): ?string
    {
        return $this->motDePasse;
    }

    public function setMotDePasse(?string $motDePasse): static
    {
        $this->motDePasse = $motDePasse;

        return $this;
    }

    public function isAccepteSms(): bool
    {
        return $this->accepteSms;
    }

    public function setAccepteSms(bool $accepteSms): static
    {
        $this->accepteSms = $accepteSms;

        return $this;
    }

    public function isAccepteEmail(): bool
    {
        return $this->accepteEmail;
    }

    public function setAccepteEmail(bool $accepteEmail): static
    {
        $this->accepteEmail = $accepteEmail;

        return $this;
    }

    public function isDispenseAdhesion(): bool
    {
        return $this->dispenseAdhesion;
    }

    public function setDispenseAdhesion(bool $dispenseAdhesion): static
    {
        $this->dispenseAdhesion = $dispenseAdhesion;

        return $this;
    }

    public function getIban(): ?string
    {
        return $this->iban;
    }

    public function setIban(?string $iban): static
    {
        $this->iban = $iban;

        return $this;
    }

    public function getBic(): ?string
    {
        return $this->bic;
    }

    public function setBic(?string $bic): static
    {
        $this->bic = $bic;

        return $this;
    }

    public function getCreeLe(): \DateTimeImmutable
    {
        return $this->creeLe;
    }

    public function setCreeLe(\DateTimeImmutable $creeLe): static
    {
        $this->creeLe = $creeLe;

        return $this;
    }
}
