<?php

namespace App\DataFixtures;

use App\Factory\SponsorFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\File\File;

class SponsorFixtures extends Fixture
{
    private ParameterBagInterface $params;

    public function __construct(ParameterBagInterface $params)
    {
        $this->params = $params;
    }
    public function load(ObjectManager $manager): void
    {

        SponsorFactory::createMany(30);


        $imgDir = $this->params->get('kernel.project_dir') . '/assets/img/sponsor/';

        $logoCS = file_exists($imgDir . 'cs.png') ? file_get_contents($imgDir . 'cs.png') : null;
        $logoRalph = file_exists($imgDir . 'Ralph-Lauren.png') ? file_get_contents($imgDir . 'Ralph-Lauren.png') : null;

        SponsorFactory::createSequence([
            [
                'name' => 'A - Chicken Street',
                'webSiteUrl' => 'https://restaurants.chickenstreet.fr/reims-centre-ville/',
                'description' => 'Spécialiste de la restauration rapide proposant des recettes uniques de Naans revisités
                au poulet frit et des burgers gourmands.',
                'city' => 'Reims',
                'postalCode' => '51100',
                'logo' => $logoCS,
                'email' => 'contact@chickenstreet-reims.fr',
                'contactNumber' => '032600'
            ],
            [
                'name' => 'AB - Ralph Lauren',
                'webSiteUrl' => 'https://www.ralphlauren.fr/',
                'description' => 'Leader mondial du luxe, Ralph Lauren définit le style américain authentique
                à travers des vêtements, des accessoires et des parfums haut de gamme.',
                'city' => 'New York',
                'postalCode' => '10022',
                'logo' => $logoRalph,
                'email' => 'corporate@ralphlauren.com',
                'contactNumber' => '01020304'
            ],
        ]);
    }
}

