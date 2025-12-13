<?php

namespace App\DataFixtures;

use App\Factory\MemberFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MemberFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        MemberFactory::createOne([
            'firstName' => 'Harry',
            'lastName' => 'Potter',
            'email' => 'root@example.com',
            'roles' => ['ROLE_ADMIN'],
        ]);

        MemberFactory::createOne([
            'firstName' => 'Dark',
            'lastName' => 'Vadore',
            'email' => 'user@example.com',
            'roles' => ['ROLE_USER'],
        ]);

        MemberFactory::createMany(50);
    }
}
