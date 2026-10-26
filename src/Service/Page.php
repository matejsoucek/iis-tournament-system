<?php

namespace App\Service;

use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;

class Page
{
    public const PER_PAGE = 20;

    public function __construct(
        public array $items,
        public int $page,
        public int $total,
    ) {
    }

    public static function fromQuery(QueryBuilder $qb, int $page): self
    {
        $page = max(1, $page);
        $qb->setFirstResult(($page - 1) * self::PER_PAGE)->setMaxResults(self::PER_PAGE);
        $paginator = new Paginator($qb);
        return new self(iterator_to_array($paginator), $page, count($paginator));
    }

    public static function fromArray(array $items, int $page): self
    {
        $page = max(1, $page);
        return new self(array_slice($items, ($page - 1) * self::PER_PAGE, self::PER_PAGE), $page, count($items));
    }

    public function getPages(): int
    {
        return max(1, (int) ceil($this->total / self::PER_PAGE));
    }

    public function getPerPage(): int
    {
        return self::PER_PAGE;
    }
}
