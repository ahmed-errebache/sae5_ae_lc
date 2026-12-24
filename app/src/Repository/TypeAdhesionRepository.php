<?php

namespace App\Repository;

use App\Entity\TypeAdhesion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Recherches dans la table type_adhesion.
 * find(), findAll(), findBy() et findOneBy() existent déjà ; les autres s'ajoutent ici.
 *
 * @extends ServiceEntityRepository<TypeAdhesion>
 */
class TypeAdhesionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TypeAdhesion::class);
    }
}
