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
        SponsorFactory::createMany(50);
    }
}
