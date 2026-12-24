<?php

namespace App\Repository;

use App\Entity\DateLivraison;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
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
}
