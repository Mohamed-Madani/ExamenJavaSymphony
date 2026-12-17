<?php

namespace App\Dto;

use App\Entity\Reservation;

final readonly class MaterielListDto
{
    public function __construct(
        public string $reference,
        public string $client,
        public string $telephone,
        public string $materiel,
        public int $quantite,
        public \DateTimeImmutable $du,
        public \DateTimeImmutable $au,
        public string $statut,
    ) {
    }

    public static function fromReservation(Reservation $reservation): self
    {
        return new self(
            $reservation->getReference(),
            $reservation->getClient()->getNom(),
            $reservation->getClient()->getTelephone(),
            $reservation->getStock()->getType()->libelle(),
            $reservation->getQuantite(),
            $reservation->getDateDebut(),
            $reservation->getDateFin(),
            $reservation->getStatut()->value,
        );
    }
}