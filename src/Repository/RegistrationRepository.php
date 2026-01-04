<?php

namespace App\Repository;

use App\Entity\Registration;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Registration>
 */
class RegistrationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Registration::class);
    }

    public function findUpcomingByMember(\App\Entity\Member $member): array
    {
        return $this->createQueryBuilder('r')
            ->join('r.event', 'e')
            ->andWhere('r.member = :member')
            ->andWhere('e.dateEvent >= :today')
            ->setParameter('member', $member)
            ->setParameter('today', new \DateTime('today'))
            ->orderBy('e.dateEvent', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findPastByMemberAndYear(\App\Entity\Member $member, int $year): array
    {
        $startOfYear = new \DateTime("$year-01-01");
        $today = new \DateTime('today');

        return $this->createQueryBuilder('r')
            ->join('r.event', 'e')
            ->andWhere('r.member = :member')
            ->andWhere('e.dateEvent < :today')
            ->andWhere('e.dateEvent >= :startOfYear')
            ->setParameter('member', $member)
            ->setParameter('today', $today)
            ->setParameter('startOfYear', $startOfYear)
            ->orderBy('e.dateEvent', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
