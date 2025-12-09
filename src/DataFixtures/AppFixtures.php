<?php

namespace App\DataFixtures;

use App\Entity\Departement;
use App\Entity\Employe;
use App\Repository\DepartementRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly DepartementRepository $departementR
    ) {
        // NE RIEN METTRE ICI
    }

    public function load(ObjectManager $manager): void
    {
        // Création des départements
        for ($i = 0; $i <= 10; $i++) {
            $departement = new Departement();
            $departement->setName('Departement ' . $i);
            $departement->setCreatAt(new \DateTimeImmutable());
            $departement->setIsActive(true);
            $this->em->persist($departement);
        }

        $this->em->flush();

        // Récupérer les départements créés
        $departements = $this->departementR->findAll();

        // Création des employés associés
        foreach ($departements as $departement) {
            for ($j = 0; $j <= 10; $j++) {
                $employe = new Employe();
                $employe->setName('Employe ' . $j . ' __ ' . $departement->getName());
                $employe->setCreateAt(new \DateTimeImmutable());
                $employe->setIsActive(true);
                $employe->setDepartement($departement);
                $this->em->persist($employe);
            }
        }

        $this->em->flush();
    }
}