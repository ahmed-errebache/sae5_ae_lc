<?php

namespace App\Repository;

use App\Entity\DateLivraison;
use App\Entity\Tournee;
use App\Enum\Frequence;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Recherches dans la table date_livraison.
 * find(), findAll(), findBy() et findOneBy() existent déjà ; les autres s'ajoutent ici.
 *
 * @extends ServiceEntityRepository<DateLivraison>
 */
class DateLivraisonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, DateLivraison::class);
    }

    /**
     * Les 4 prochaines livraisons d'une tournée, pour une fréquence.
     *
     * Toutes les séries de semaines sont réunies. Il y a donc une date par semaine, même pour une livraison
     * par mois (4 séries) : la date choisie comme première livraison détermine la série de l'abonnement.
     *
     * @return DateLivraison[]
     */
    public function findProchaines(Tournee $tournee, Frequence $frequence, \DateTimeImmutable $aPartirDu): array
    {
        return $this->createQueryBuilder('date')
            ->join('date.calendrier', 'calendrier')
            ->where('calendrier.tournee = :tournee')
            ->andWhere('calendrier.frequence = :frequence')
            ->andWhere('date.datePrevue >= :aPartirDu')
            ->setParameter('tournee', $tournee)
            ->setParameter('frequence', $frequence)
            ->setParameter('aPartirDu', $aPartirDu, Types::DATE_IMMUTABLE)
            ->orderBy('date.datePrevue')
            ->setMaxResults(4)
            ->getQuery()
            ->getResult();
    }
}
