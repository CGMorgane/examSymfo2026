<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Voiture;
use App\Entity\Image;

class VoitureFixtures extends Fixture
{
    /**
     * Remplit la base avec 6 voitures de test et 3 images de galerie pour chacune
     *
     * @param ObjectManager $manager
     * @return void
     */
    public function load(ObjectManager $manager): void
    {
        $fichiers = ['audi-a3', 'bmw-serie1', 'peugeot-308', 'vw-golf', 'renault-clio', 'toyota-yaris'];
        $marques = ['Audi', 'BMW', 'Peugeot', 'Volkswagen', 'Renault', 'Toyota'];
        $modeles = ['A3', 'Série 1', '308', 'Golf', 'Clio', 'Yaris'];
        $carburants = ['Essence', 'Diesel', 'Hybride', 'Électrique'];
        $transmissions = ['Manuelle', 'Automatique'];

        for ($i = 0; $i < count($marques); $i++){
            $voiture = new Voiture();
            $voiture->setMarque($marques[$i])
                ->setModele($modeles[$i])
                ->setImageCouverture("{$fichiers[$i]}.jpg")
                ->setKm(mt_rand(5000, 200000))
                ->setPrix(mt_rand(5000, 50000))
                ->setNbProprietaires(mt_rand(1, 4))
                ->setCylindree(mt_rand(1000, 4000))
                ->setPuissance(mt_rand(70, 250))
                ->setCarburant($carburants[array_rand($carburants)])
                ->setAnneeMiseEnCirculation(mt_rand(2010, 2024))
                ->setTransmission($transmissions[array_rand($transmissions)])
                ->setAnneeMiseEnCirculation(mt_rand(2010, 2024))
                ->setAnneeMiseEnCirculation(mt_rand(2010, 2024))
                ->setDescription("lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.")
                ->setOptions($i % 2 === 0 ? "GPS, caméra de recul, sièges chauffants" : null);
            $manager->persist($voiture);

            for ($j = 1; $j <= 3; $j++) {
                $image = new Image();
                $image->setUrl("{$fichiers[$i]}-{$j}.jpg")
                    ->setLegende("Photo $j");
                $voiture->addImage($image);
                $manager->persist($image);
            }
        }
        $manager->flush();
    }
}
