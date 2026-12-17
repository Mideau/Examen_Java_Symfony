<?php

namespace App\Repository;

use App\Entity\Stock;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class StockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Stock::class);
    }

    public function findStockAndClient(): array
    {
        return $this->createQueryBuilder('s')
            ->addSelect('m', 'r', 'c')
            ->join('s.materiel', 'm')
            ->join('m.reservations', 'r')
            ->join('r.client', 'c')
            ->getQuery()
            ->getResult();
    }
}
