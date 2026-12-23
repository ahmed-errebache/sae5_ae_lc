<?php

namespace App\Repository;

use App\Entity\TypePanier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Recherches dans la table type_panier.
 * find(), findAll(), findBy() et findOneBy() existent déjà ; les autres s'ajoutent ici.
 *
 * @extends ServiceEntityRepository<TypePanier>
 */
class TypePanierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TypePanier::class);
    }
}
