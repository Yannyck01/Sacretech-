<?php

namespace App\Repository;

use App\Entity\Sponsor;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Sponsor>
 */
class SponsorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sponsor::class);
    }

    public function searchSponsor(string $text): array
    {
        $qb = $this->createQueryBuilder('c');
        $qb->orderBy('c.name', 'ASC');

        if ('' !== $text) {
            $qb->leftJoin('c.events', 'events')
                ->addSelect('events');
        }
        $qb->setParameter('text', '%'.$text.'%')
            ->where('c.name LIKE :text');
        $query = $qb->getQuery();

        return $query->getResult();

    }
}
