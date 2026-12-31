<?php

namespace App\Repository;

use App\Entity\PointDepot;
use App\Enum\CategorieDepot;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Recherches dans la table point_depot.
 * find(), findAll(), findBy() et findOneBy() existent déjà ; les autres s'ajoutent ici.
 *
 * @extends ServiceEntityRepository<PointDepot>
 */
class PointDepotRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PointDepot::class);
    }

    /**
     * Les dépôts montrés au public, sur la carte et dans le formulaire de commande.
     *
     * Cahier des charges § 3.2 : les dépôts professionnels n'en font jamais partie.
     * Les arrêts et les tournées sont lus dans la même requête, car ils donnent les jours de retrait.
     *
     * @return PointDepot[]
     */
    public function findPourLePublic(): array
    {
        return $this->createQueryBuilder('depot')
            ->addSelect('arret', 'tournee')
            ->leftJoin('depot.arrets', 'arret')
            ->leftJoin('arret.tournee', 'tournee')
            ->where('depot.categorie != :professionnel')
            ->setParameter('professionnel', CategorieDepot::Professionnel)
            ->orderBy('depot.nom')
            ->addOrderBy('arret.id')
            ->getQuery()
            ->getResult();
    }
}
