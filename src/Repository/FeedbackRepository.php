<?php

namespace App\Repository;

use App\Entity\Event;
use App\Entity\Feedback;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Feedback>
 */
class FeedbackRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Feedback::class);
    }

    public function getAverageGradeByEvent(Event $event): ?float
    {
        return $this->createQueryBuilder('f')
            ->select('AVG(f.grade)')
            ->join('f.registration', 'r')
            ->where('r.event = :event')
            ->setParameter('event', $event)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Récupère tous les feedbacks d'un événement.
     */
    public function findFeedbacksByEvent(Event $event): array
    {
        return $this->createQueryBuilder('f')
            ->join('f.registration', 'r')
            ->join('r.member', 'm')
            ->addSelect('r', 'm')
            ->andWhere('r.event = :val')
            ->setParameter('val', $event)
            ->orderBy('f.date', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
