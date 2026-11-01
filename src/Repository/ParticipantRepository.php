<?php

namespace App\Repository;

use App\Entity\Participant;
use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\ParticipantStatus;
use App\Enum\TournamentStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ParticipantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Participant::class);
    }

    public function findForPlayer(Tournament $tournament, User $user): ?Participant
    {
        return $this->createQueryBuilder('p')
            ->join('p.players', 'pp')
            ->andWhere('p.tournament = :t AND pp.user = :u')
            ->setParameter('t', $tournament)->setParameter('u', $user)
            ->getQuery()->getOneOrNullResult();
    }
}
