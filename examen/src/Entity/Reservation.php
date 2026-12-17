<?php

namespace App\Entity;

use App\Enum\StatutReservation;
use App\Entity\Stock;
use App\Repository\ReservationRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\Trait\TimestampableTrait;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Reservation
{
    use TimestampableTrait;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, unique: true)]
    private ?string $reference = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Stock $stock = null;

    #[ORM\Column]
    private ?int $quantite = null;

    #[ORM\Column(type: 'date_immutable')]
    private ?\DateTimeImmutable $dateDebut = null;

    #[ORM\Column(type: 'date_immutable')]
    private ?\DateTimeImmutable $dateFin = null;

    #[ORM\Column(length: 20, enumType: StatutReservation::class)]
    private StatutReservation $statut = StatutReservation::EN_ATTENTE;

    public function getId(): ?int { return $this->id; }

    public function getReference(): ?string { return $this->reference; }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;
        return $this;
    }

    public function getClient(): ?Client { return $this->client; }

    public function setClient(?Client $client): static
    {
        $this->client = $client;
        return $this;
    }

    public function getStock(): ?Stock {
        return $this->stock;
        }

    public function setStock(?Stock $stock): static
    {
        $this->stock = $stock;
        return $this;
    }

    public function getQuantite(): ?int { return $this->quantite; }

    public function setQuantite(int $quantite): static
    {
        $this->quantite = $quantite;
        return $this;
    }

    public function getDateDebut(): ?\DateTimeImmutable { return $this->dateDebut; }

    public function setDateDebut(\DateTimeImmutable $dateDebut): static
    {
        $this->dateDebut = $dateDebut;
        return $this;
    }

    public function getDateFin(): ?\DateTimeImmutable { return $this->dateFin; }

    public function setDateFin(\DateTimeImmutable $dateFin): static
    {
        $this->dateFin = $dateFin;
        return $this;
    }

    public function getStatut(): StatutReservation { return $this->statut; }

    public function setStatut(StatutReservation $statut): static
    {
        $this->statut = $statut;
        return $this;
    }
}