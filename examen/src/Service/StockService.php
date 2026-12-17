<?php

namespace App\Service;

use App\Dto\MaterielListDto;
use App\Repository\StockRepository;

class StockService
{
    public function __construct(
        private readonly StockRepository $stockRepository,
    ) {
    }

    /**
     * @return MaterielListDto[]
     */
    public function listerStockEtClient(): array
    {
        $lignes = [];

        foreach ($this->stockRepository->findStockAndClient() as $stock) {
            foreach ($stock->getReservations() as $reservation) {
                $lignes[] = MaterielListDto::fromReservation($reservation);
            }
        }

        usort($lignes, static fn (MaterielListDto $a, MaterielListDto $b) => strcmp($a->reference, $b->reference));

        return $lignes;
    }
}