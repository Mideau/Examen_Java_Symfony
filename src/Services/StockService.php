<?php

namespace App\Services;

use App\Dto\MaterielListDto;
use App\Repository\StockRepository;

class StockService
{
    public function __construct(private StockRepository $stockRepository) {}

    public function listerStockEtClient(): array
    {
        $liste = [];

        foreach ($this->stockRepository->findStockAndClient() as $stock) {
            foreach ($stock->getMateriel()->getReservations() as $reservation) {
                $liste[] = new MaterielListDto(
                    $reservation->getReference(),
                    $reservation->getClient()->getNom(),
                    $reservation->getClient()->getTelephone(),
                    $reservation->getMateriel()->getType()->value,
                    $reservation->getQuantite(),
                    $reservation->getDateDebut()->format('d/m/Y'),
                    $reservation->getDateFin()->format('d/m/Y'),
                    $reservation->getStatut()->value,
                );
            }
        }

        usort($liste, fn ($a, $b) => strcmp($a->reference, $b->reference));

        return $liste;
    }
}
