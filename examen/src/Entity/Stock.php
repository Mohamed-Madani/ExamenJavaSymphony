<?php

namespace App\Entity;

use App\Entity\Trait\TimestampableTrait;
use App\Enum\StatutReservation;
use App\Enum\TypeMateriel;
use App\Repository\StockRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StockRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Stock
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, unique: true, enumType: TypeMateriel::class)]
    private ?TypeMateriel $type = null;

    #[ORM\Column]
    private int $quantiteTotale = 0;

    /** @var Collection<int, Reservation> */
    #[ORM\OneToMany(mappedBy: 'stock', targetEntity: Reservation::class)]
    private Collection $reservations;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getType(): ?TypeMateriel { return $this->type; }

    public function setType(TypeMateriel $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getQuantiteTotale(): int { return $this->quantiteTotale; }

    public function setQuantiteTotale(int $quantiteTotale): static
    {
        $this->quantiteTotale = $quantiteTotale;
        return $this;
    }

    /** @return Collection<int, Reservation> */
    public function getReservations(): Collection { return $this->reservations; }

    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservations->contains($reservation)) {
            $this->reservations->add($reservation);
            $reservation->setStock($this);
        }
        return $this;
    }

    public function getQuantiteReservee(): int
    {
        $total = 0;
        foreach ($this->reservations as $reservation) {
            if ($reservation->getStatut() !== StatutReservation::RENDUE) {
                $total += $reservation->getQuantite();
            }
        }
        return $total;
    }

    public function getQuantiteDisponible(): int
    {
        return $this->quantiteTotale - $this->getQuantiteReservee();
    }

    public function __toString(): string
    {
        return $this->type?->libelle() ?? '';
    }
}