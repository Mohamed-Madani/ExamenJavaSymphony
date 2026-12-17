<?php

namespace App\Dto;

use App\Entity\Stock;
use App\Enum\TypeMateriel;

final readonly class MaterielListDto
{
    public function __construct(
        public TypeMateriel $type,
        public string $libelle,
        public int $quantiteTotale,
        public int $quantiteReservee,
        public int $quantiteDisponible,
    ) {
    }

    public static function fromEntity(Stock $stock): self
    {
        return new self(
            $stock->getType(),
            $stock->getType()->libelle(),
            $stock->getQuantiteTotale(),
            $stock->getQuantiteReservee(),
            $stock->getQuantiteDisponible(),
        );
    }
}