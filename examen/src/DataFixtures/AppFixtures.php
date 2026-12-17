<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Materiel;
use App\Entity\Reservation;
use App\Enum\StatutReservation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $materiels = [];
        foreach (['Chaise', 'Bâche', 'Sono'] as $libelle) {
            $materiel = new Materiel();
            $materiel->setLibelle($libelle);
            $manager->persist($materiel);
            $materiels[$libelle] = $materiel;
        }

        $donnees = [
            ['SB-001', 'Awa Ndiaye',  '771112233', 'Chaise', 150, '2027-01-09', '2027-01-10', StatutReservation::EN_ATTENTE],
            ['SB-002', 'Modou Fall',  '762223344', 'Bâche',    2, '2027-01-15', '2027-01-18', StatutReservation::EN_ATTENTE],
            ['SB-003', 'Fatou Sarr',  '783334455', 'Sono',     1, '2027-02-01', '2027-02-01', StatutReservation::CONFIRMEE],
            ['SB-004', 'Cheikh Ba',   '704445566', 'Chaise',  80, '2027-01-10', '2027-01-14', StatutReservation::CONFIRMEE],
            ['SB-005', 'Khady Gueye', '775556677', 'Chaise',  40, '2027-03-01', '2027-03-04', StatutReservation::RENDUE],
        ];

        foreach ($donnees as [$reference, $nom, $telephone, $materiel, $quantite, $du, $au, $statut]) {
            $client = new Client();
            $client->setNom($nom)->setTelephone($telephone);
            $manager->persist($client);

            $reservation = new Reservation();
            $reservation->setReference($reference)
                ->setClient($client)
                ->setMateriel($materiels[$materiel])
                ->setQuantite($quantite)
                ->setDateDebut(new \DateTimeImmutable($du))
                ->setDateFin(new \DateTimeImmutable($au))
                ->setStatut($statut);

            $manager->persist($reservation);
        }

        $manager->flush();
    }
}