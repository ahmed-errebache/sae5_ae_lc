<?php

namespace App\Repository;

use App\Entity\CategorieClient;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Recherches dans la table categorie_client.
 * find(), findAll(), findBy() et findOneBy() existent déjà ; les autres s'ajoutent ici.
 *
 * @extends ServiceEntityRepository<CategorieClient>
 */
class CategorieClientRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CategorieClient::class);
    }
}
