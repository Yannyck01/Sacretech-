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

    public function findByFilters(string $search = '', ?string $type = null, bool $isUpcoming = true): array
    {
        $qb = $this->createQueryBuilder('e');
        if ($isUpcoming) {
            $qb->andWhere('e.dateEvent >= :now');
        } else {
            $qb->andWhere('e.dateEvent < :now');
        }
        $qb->setParameter('now', new \DateTime());
        if (!empty($search)) {
            $qb->andWhere('e.title LIKE :search OR e.description LIKE :search')
                ->setParameter('search', '%'.$search.'%');
        }
        if ($type) {
            $qb->andWhere('e.type = :type')
                ->setParameter('type', $type);
        }
        $qb->orderBy('e.dateEvent', $isUpcoming ? 'ASC' : 'DESC');

        return $qb->getQuery()->getResult();
    }
}
