<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Reservation;
use App\Entity\Stock;
use App\Enum\StatutReservation;
use App\Enum\TypeMateriel;
use App\Service\ReferenceService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly ReferenceService $referenceService,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $stocks = [];
        foreach ([[TypeMateriel::CHAISE, 500], [TypeMateriel::BACHE, 10], [TypeMateriel::SONO, 3]] as [$type, $quantite]) {
            $stock = new Stock();
            $stock->setType($type)->setQuantiteTotale($quantite);
            $manager->persist($stock);
            $stocks[$type->value] = $stock;
        }

        $donnees = [
            ['Awa Ndiaye',  '771112233', TypeMateriel::CHAISE, 150, '2027-01-09', '2027-01-10', StatutReservation::EN_ATTENTE],
            ['Modou Fall',  '762223344', TypeMateriel::BACHE,    2, '2027-01-15', '2027-01-18', StatutReservation::EN_ATTENTE],
            ['Fatou Sarr',  '783334455', TypeMateriel::SONO,     1, '2027-02-01', '2027-02-01', StatutReservation::CONFIRMEE],
            ['Cheikh Ba',   '704445566', TypeMateriel::CHAISE,  80, '2027-01-10', '2027-01-14', StatutReservation::CONFIRMEE],
            ['Khady Gueye', '775556677', TypeMateriel::CHAISE,  40, '2027-03-01', '2027-03-04', StatutReservation::RENDUE],
        ];

        foreach ($donnees as [$nom, $telephone, $type, $quantite, $du, $au, $statut]) {
            $client = new Client();
            $client->setNom($nom)->setTelephone($telephone);
            $manager->persist($client);

            $reservation = new Reservation();
            $reservation->setReference($this->referenceService->generate())
                ->setClient($client)
                ->setStock($stocks[$type->value])
                ->setQuantite($quantite)
                ->setDateDebut(new \DateTimeImmutable($du))
                ->setDateFin(new \DateTimeImmutable($au))
                ->setStatut($statut);

            $manager->persist($reservation);
        }

        $manager->flush();
    }
}