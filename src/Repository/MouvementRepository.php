<?php

namespace App\Repository;

use App\Entity\Mouvement;
use App\Entity\Outil;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Mouvement>
 */
class MouvementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Mouvement::class);
    }

    public function findLatestForTool(Outil $outil): ?Mouvement
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.outil = :outil')
            ->setParameter('outil', $outil)
            ->orderBy('m.dateEmprunt', 'DESC')
            ->addOrderBy('m.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
