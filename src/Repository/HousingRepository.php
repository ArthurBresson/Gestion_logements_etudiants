<?php

namespace App\Repository;

use App\Entity\Housing;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Housing>
 */
class HousingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Housing::class);
    }


    public function search(string $search = '', int $limit = 18, int $offset = 0): array
    {
        $qb = $this->createQueryBuilder('h')
            ->orderBy('h.id', 'DESC')
            ->setMaxResults($limit)
            ->setFirstResult($offset);

        $search = trim($search);

        if ($search !== '') {
            $qb->andWhere('
            LOWER(h.title) LIKE :q
            OR LOWER(h.city) LIKE :q
            OR LOWER(h.address) LIKE :q
            OR LOWER(h.type) LIKE :q
        ')
                ->setParameter('q', '%' . mb_strtolower($search) . '%');
        }

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return Housing[] Returns an array of Housing objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('h')
    //            ->andWhere('h.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('h.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Housing
    //    {
    //        return $this->createQueryBuilder('h')
    //            ->andWhere('h.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
