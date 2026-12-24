<?php

namespace App\Entity;

use App\Repository\JardinRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Structure qui utilise l'application : un Jardin de Cocagne.
 *
 * L'outil peut accueillir plusieurs jardins : chacun a ses produits, ses dépôts et ses utilisateurs.
 */
#[ORM\Entity(repositoryClass: JardinRepository::class)]
class Jardin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Nom affiché aux clients */
    #[ORM\Column(length: 255)]
    private ?string $nomCommercial = null;

    /** Nom légal de la structure */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $raisonSociale = null;

    #[ORM\Column(length: 14, nullable: true)]
    private ?string $siret = null;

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

    /** Chemin de l'image */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $logo = null;

    /** Compte bancaire du jardin */
    #[ORM\Column(length: 34, nullable: true)]
    private ?string $iban = null;

    /** Code de la banque */
    #[ORM\Column(length: 11, nullable: true)]
    private ?string $bic = null;

    /** Identifiant nécessaire pour les prélèvements SEPA */
    #[ORM\Column(length: 35, nullable: true)]
    private ?string $ics = null;

    /** Vrai si le jardin est soumis à la TVA */
    #[ORM\Column]
    private bool $assujettiTva = false;

    /** Début de la période d'adhésion : seuls le jour et le mois comptent */
    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $debutPeriodeAdhesion = null;

    /** Après cette date, une nouvelle adhésion vaut jusqu'à la fin de la période suivante */
    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateCharniere = null;

    /** Position sur la carte. Vide : le lieu n'apparaît pas sur la carte. */
    #[ORM\Column(type: Types::DECIMAL, precision: 9, scale: 6, nullable: true)]
    private ?string $latitude = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 9, scale: 6, nullable: true)]
    private ?string $longitude = null;

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomCommercial(): ?string
    {
        return $this->nomCommercial;
    }

    public function setNomCommercial(string $nomCommercial): static
    {
        $this->nomCommercial = $nomCommercial;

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

    public function getSiret(): ?string
    {
        return $this->siret;
    }

    public function setSiret(?string $siret): static
    {
        $this->siret = $siret;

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

    public function getLogo(): ?string
    {
        return $this->logo;
    }

    public function setLogo(?string $logo): static
    {
        $this->logo = $logo;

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

    public function getIcs(): ?string
    {
        return $this->ics;
    }

    public function setIcs(?string $ics): static
    {
        $this->ics = $ics;

        return $this;
    }

    public function isAssujettiTva(): bool
    {
        return $this->assujettiTva;
    }

    public function setAssujettiTva(bool $assujettiTva): static
    {
        $this->assujettiTva = $assujettiTva;

        return $this;
    }

    public function getDebutPeriodeAdhesion(): ?\DateTimeImmutable
    {
        return $this->debutPeriodeAdhesion;
    }

    public function setDebutPeriodeAdhesion(?\DateTimeImmutable $debutPeriodeAdhesion): static
    {
        $this->debutPeriodeAdhesion = $debutPeriodeAdhesion;

        return $this;
    }

    public function getDateCharniere(): ?\DateTimeImmutable
    {
        return $this->dateCharniere;
    }

    public function setDateCharniere(?\DateTimeImmutable $dateCharniere): static
    {
        $this->dateCharniere = $dateCharniere;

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
