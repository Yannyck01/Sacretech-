<?php

namespace App\DataFixtures;

use App\Factory\EventFactory;
use App\Factory\MemberFactory;
use App\Factory\SponsorFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        MemberFactory::createMany(30);

        SponsorFactory::createMany(30);

        EventFactory::createMany(24);

        $manager->flush();
    }
}
