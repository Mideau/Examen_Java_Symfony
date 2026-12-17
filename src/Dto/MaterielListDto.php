<?php

namespace App\Dto;

final readonly class MaterielListDto
{
    public function __construct(
        public string $reference,
        public string $client,
        public string $telephone,
        public string $materiel,
        public int $quantite,
        public string $du,
        public string $au,
        public string $statut,
    ) {}
}
