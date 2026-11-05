<?php

namespace App\Repository;

use App\Entity\TournamentMatch;
use App\Entity\User;
use App\Enum\TournamentStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

class TournamentMatchRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TournamentMatch::class);
    }

    private function forUserQb(User $user): QueryBuilder
    {
        return $this->createQueryBuilder('m')
            ->distinct()
            ->join('m.tournament', 't')
            ->leftJoin('m.participant1', 'p1')->leftJoin('p1.players', 'pp1')
            ->leftJoin('m.participant2', 'p2')->leftJoin('p2.players', 'pp2')
            ->andWhere('pp1.user = :u OR pp2.user = :u')
            ->andWhere('m.bye = false')
            ->setParameter('u', $user);
    }

    public function findUpcomingForUser(User $user, int $limit = 10): array
    {
        return $this->forUserQb($user)
            ->andWhere('m.winner IS NULL AND t.status = :running')->setParameter('running', TournamentStatus::Running)
            ->orderBy('m.scheduledAt', 'ASC')->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    public function findPlayedForUser(User $user, ?int $limit = 10): array
    {
        return $this->forUserQb($user)
            ->andWhere('m.winner IS NOT NULL')
            ->orderBy('m.scheduledAt', 'DESC')->setMaxResults($limit)
            ->getQuery()->getResult();
    }
}
