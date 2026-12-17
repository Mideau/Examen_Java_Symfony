<?php

namespace App\Dto;

use App\Entity\Materiel;

// Données affichées dans une liste de matériels
final readonly class MaterielListDto
{
    public function __construct(
        public int $id,
        public string $type,
        public int $stock,
    ) {}

    public static function fromEntity(Materiel $materiel): self
    {
        return new self($materiel->getId(), $materiel->getType()->value, $materiel->getStock()?->getQuantite() ?? 0);
    }
}
