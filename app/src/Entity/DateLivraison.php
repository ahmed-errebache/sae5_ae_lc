<?php

namespace App\Entity;

use App\Repository\DateLivraisonRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Un jour de livraison d'un calendrier.
 */
#[ORM\Entity(repositoryClass: DateLivraisonRepository::class)]
class DateLivraison
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'dates')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Calendrier $calendrier = null;

    /** Jour de livraison retenu */
    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $datePrevue = null;

    /** Jour d'origine, si la livraison a été décalée (jour férié) */
    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateInitiale = null;

    // Lecture (get, is) et modification (set, add, remove) des propriétés, au format de make:entity

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCalendrier(): ?Calendrier
    {
        return $this->calendrier;
    }

    public function setCalendrier(Calendrier $calendrier): static
    {
        $this->calendrier = $calendrier;

        return $this;
    }

    public function getDatePrevue(): ?\DateTimeImmutable
    {
        return $this->datePrevue;
    }

    public function setDatePrevue(\DateTimeImmutable $datePrevue): static
    {
        $this->datePrevue = $datePrevue;

        return $this;
    }

    public function getDateInitiale(): ?\DateTimeImmutable
    {
        return $this->dateInitiale;
    }

    public function setDateInitiale(?\DateTimeImmutable $dateInitiale): static
    {
        $this->dateInitiale = $dateInitiale;

        return $this;
    }
}
