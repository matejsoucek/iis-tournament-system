<?php

namespace App\Repository;

use App\Entity\Team;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

class TeamRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Team::class);
    }

    public function searchQb(?string $q): QueryBuilder
    {
        $qb = $this->createQueryBuilder('t')->orderBy('t.name', 'ASC');
        if ($q) {
            $qb->andWhere('t.name LIKE :q')->setParameter('q', '%'.$q.'%');
        }
        return $qb;
    }

    public function findManagedBy(User $user): array
    {
        return $this->findBy(['manager' => $user], ['name' => 'ASC']);
    }
}
