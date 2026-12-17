<?php

namespace App\Repository;

use App\Entity\Stock;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Stock>
 */
class StockRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Stock::class);
    }

    /**
     * Retourne les stocks avec leurs réservations et le client de chaque réservation.
     *
     * @return Stock[]
     */
    public function findStockAndClient(): array
    {
        return $this->createQueryBuilder('s')
            ->innerJoin('s.reservations', 'r')
            ->addSelect('r')
            ->innerJoin('r.client', 'c')
            ->addSelect('c')
            ->orderBy('r.reference', 'ASC')
            ->getQuery()
            ->getResult();
    }
}