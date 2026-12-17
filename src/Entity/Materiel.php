<?php

namespace App\Entity;

use App\Enum\TypeMateriel;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Materiel
{
    use TimestampTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20, enumType: TypeMateriel::class)]
    private ?TypeMateriel $type = null;

    #[ORM\OneToOne(mappedBy: 'materiel')]
    private ?Stock $stock = null;

    /** @var Collection<int, Reservation> */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'materiel')]
    private Collection $reservations;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getType(): ?TypeMateriel { return $this->type; }
    public function setType(TypeMateriel $type): static { $this->type = $type; return $this; }

    public function getStock(): ?Stock { return $this->stock; }

    /** @return Collection<int, Reservation> */
    public function getReservations(): Collection { return $this->reservations; }

    public function __toString(): string { return $this->type?->value ?? ''; }
}
