<?php

namespace App\Repository;

use App\Entity\Tournament;
use App\Entity\User;
use App\Enum\TournamentStatus;
use App\Enum\TournamentType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

class TournamentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tournament::class);
    }

    public function searchQb(?string $q, ?TournamentStatus $status, ?TournamentType $type, ?string $discipline): QueryBuilder
    {
        $qb = $this->createQueryBuilder('t')
            ->andWhere('t.status IN (:public)')->setParameter('public', TournamentStatus::public())
            ->orderBy('t.startAt', 'DESC');
        if ($q) {
            $qb->andWhere('t.name LIKE :q OR t.description LIKE :q')->setParameter('q', '%'.$q.'%');
        }
        if ($status !== null) {
            $qb->andWhere('t.status = :status')->setParameter('status', $status);
        }
        if ($type !== null) {
            $qb->andWhere('t.type = :type')->setParameter('type', $type);
        }
        if ($discipline !== null && $discipline !== '') {
            $qb->andWhere('t.discipline = :d')->setParameter('d', $discipline);
        }
        return $qb;
    }

    public function findByStatus(TournamentStatus $status, int $limit = 6, string $order = 'ASC'): array
    {
        return $this->findBy(['status' => $status], ['startAt' => $order], $limit);
    }

    public function findDisciplines(): array
    {
        return array_column($this->createQueryBuilder('t')
            ->select('DISTINCT t.discipline')->orderBy('t.discipline')
            ->getQuery()->getScalarResult(), 'discipline');
    }

    public function findManagedBy(User $user): array
    {
        return $this->findBy(['manager' => $user], ['startAt' => 'DESC']);
    }

    public function findPlayedBy(User $user): array
    {
        return $this->createQueryBuilder('t')
            ->join('t.participants', 'p')->join('p.players', 'pp')
            ->andWhere('pp.user = :u AND p.status != :rejected')
            ->setParameter('u', $user)->setParameter('rejected', \App\Enum\ParticipantStatus::Rejected)
            ->orderBy('t.startAt', 'DESC')
            ->getQuery()->getResult();
    }
}
