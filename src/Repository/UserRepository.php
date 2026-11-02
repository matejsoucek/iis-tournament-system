<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

class UserRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    public function searchQb(?string $q, bool $onlyActive = true): QueryBuilder
    {
        $qb = $this->createQueryBuilder('u')->orderBy('u.username', 'ASC');
        if ($onlyActive) {
            $qb->andWhere('u.isActive = true');
        }
        if ($q) {
            $qb->andWhere('u.username LIKE :q OR u.displayName LIKE :q OR u.email LIKE :q')
               ->setParameter('q', '%'.$q.'%');
        }
        return $qb;
    }

}
