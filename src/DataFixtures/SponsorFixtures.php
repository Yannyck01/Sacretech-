<?php

namespace App\DataFixtures;

use App\Factory\SponsorFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\HttpFoundation\File\File;

class SponsorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $projectDir = realpath(__DIR__ . '/../../');
        $logoPath = $projectDir . '/fixtures/files/logos/logo-ufc.png';

        SponsorFactory::createMany(50);
        SponsorFactory::createOne([
            'name' => 'AUltimate Fighting Club',
            'webSiteUrl' => 'https://www.ufc.com/',
            'description' => 'MMA Organisation',
            'city' => 'Abhu Dhabi',
            'postalCode' => '8000',
            'email' => 'ufc@mail.db',
            'logoName' => 'logoufc.png',
            'logoFile' => new File($logoPath),
        ]);
    }
}
