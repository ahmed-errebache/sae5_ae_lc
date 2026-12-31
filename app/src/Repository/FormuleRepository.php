<?php

namespace App\Repository;

use App\Entity\Formule;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Recherches dans la table formule.
 * find(), findAll(), findBy() et findOneBy() existent déjà ; les autres s'ajoutent ici.
 *
 * @extends ServiceEntityRepository<Formule>
 */
class FormuleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Formule::class);
    }

    /**
     * Les formules proposées, avec leur panier, du moins cher au plus cher.
     *
     * @return Formule[]
     */
    public function findProposees(): array
    {
        return $this->createQueryBuilder('formule')
            ->addSelect('panier')
            ->join('formule.produit', 'panier')
            ->where('formule.actif = true')
            ->andWhere('panier.actif = true')
            ->orderBy('panier.prix')
            ->addOrderBy('formule.id')
            ->getQuery()
            ->getResult();
    }
}
