<?php

namespace App\Repository;

use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Event>
 */
class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    //    /**
    //     * @return Event[] Returns an array of Event objects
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

    //    public function findOneBySomeField($value): ?Event
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function search(string $search): array
    {
        $qb = $this->createQueryBuilder('e');

        if ('' !== trim($search)) {
            $qb->where(
                $qb->expr()->orX(
                    $qb->expr()->like('e.name', ':text'),
                )
            )
                ->setParameter('text', '%'.$search.'%');
        }

        return $qb
            ->orderBy('e.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Event[]
     */
    public function findPastEvent(int $year): array
    {
        $startOfYear = new \DateTime("$year-01-01");
        $today = new \DateTime('today');

        return $this->createQueryBuilder('e')
            ->andWhere('e.dateEvent < :today')
            ->andWhere('e.dateEvent >= :startOfYear')
            ->setParameter('today', $today)
            ->setParameter('startOfYear', $startOfYear)
            ->orderBy('e.dateEvent', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Event[]
     */
    public function findUpcomingEvent(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.dateEvent >= :today')
            ->setParameter('today', new \DateTime('today'))
            ->orderBy('e.dateEvent', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Event[]
     */
    public function findByType(string $searchedType): array
    {
        $qb = $this->createQueryBuilder('e');
        if ('' !== trim($searchedType)) {
            $qb->where('UPPER(e.typeEvent) = UPPER(:searchedType)')
                ->setParameter('searchedType', $searchedType);
        }
        $qb->orderBy('e.name', 'ASC');
        $query = $qb->getQuery();

        return $query->getResult();
    }
}
