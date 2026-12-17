<?php

namespace App\DataFixtures;

use App\Entity\Client;
use App\Entity\Materiel;
use App\Entity\Reservation;
use App\Entity\Stock;
use App\Enum\StatutReservation;
use App\Enum\TypeMateriel;
use App\Services\ReferenceService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function __construct(private ReferenceService $referenceService) {}

    public function load(ObjectManager $manager): void
    {
        // Quantités en stock non données par l'énoncé : valeurs d'exemple
        $stocks = ['Chaise' => 300, 'Bâche' => 10, 'Sono' => 5];

        $materiels = [];
        foreach ($stocks as $type => $quantite) {
            $materiels[$type] = (new Materiel())->setType(TypeMateriel::from($type));
            $manager->persist($materiels[$type]);
            $manager->persist((new Stock())->setMateriel($materiels[$type])->setQuantite($quantite));
        }

        $lignes = [
            ['Awa Ndiaye',  '771112233', 'Chaise', 150, '2027-01-09', '2027-01-10', 'en_attente'],
            ['Modou Fall',  '762223344', 'Bâche',    2, '2027-01-15', '2027-01-18', 'en_attente'],
            ['Fatou Sarr',  '783334455', 'Sono',     1, '2027-02-01', '2027-02-01', 'confirmee'],
            ['Cheikh Ba',   '704445566', 'Chaise',  80, '2027-01-10', '2027-01-14', 'confirmee'],
            ['Khady Gueye', '775556677', 'Chaise',  40, '2027-03-01', '2027-03-04', 'rendue'],
        ];

        foreach ($lignes as $i => [$nom, $tel, $materiel, $quantite, $du, $au, $statut]) {
            $client = (new Client())->setNom($nom)->setTelephone($tel);
            $manager->persist($client);

            $manager->persist((new Reservation())
                ->setReference($this->referenceService->generate($i + 1))
                ->setClient($client)
                ->setMateriel($materiels[$materiel])
                ->setQuantite($quantite)
                ->setDateDebut(new \DateTimeImmutable($du))
                ->setDateFin(new \DateTimeImmutable($au))
                ->setStatut(StatutReservation::from($statut)));
        }

        $manager->flush();
    }
}
