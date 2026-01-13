<?php

namespace App\Repository;

use App\Entity\Feedback;
use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class FeedbackRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Feedback::class);
    }

    public function findFeedbacksByEvent(Event $event)
    {
        return $this->createQueryBuilder('f')
            ->join('f.registration', 'r')
            ->where('r.event = :event')
            ->setParameter('event', $event)
            ->orderBy('f.date', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getAverageGradeByEvent(Event $event)
    {
        return $this->createQueryBuilder('f')
            ->select('AVG(f.grade)')
            ->join('f.registration', 'r')
            ->where('r.event = :event')
            ->setParameter('event', $event)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
