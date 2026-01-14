<?php

namespace App\Repository;

use App\Entity\Espace;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Espace>
 */
class EspaceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Espace::class);
    }

    public function search(string $searchText): array
    {
        $qb = $this->createQueryBuilder('e')
            ->addSelect('t', 'partial p.{id}')
            ->leftJoin('e.photoEspaces', 'p')
            ->leftJoin('e.tarif', 't')
            ->orderBy('e.cpEsp', 'DESC');

        if (!(empty($searchText))) {
            $qb->andWhere('e.adresseEsp LIKE :txt OR e.villeEsp LIKE :txt')
                ->setParameter('txt', '%'.$searchText.'%');
        }

        return $qb->getQuery()
            ->getResult();
    }

    public function findLatest3(): array
    {
        return $this->createQueryBuilder('e')
            ->select('e')
            ->orderBy('e.datePubliEsp', 'DESC') // Les derniers ID créés en premier
            ->setMaxResults(3)        // On en prend seulement 3
            ->getQuery()
            ->getResult();
    }
    //    /**
    //     * @return Espace[] Returns an array of Espace objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Espace
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
