<?php

namespace App\DataFixtures;

use App\Factory\MemberFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class MemberFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $assetsDir = __DIR__ . '/../../assets';

        MemberFactory::createOne([
            'firstName' => 'Harry',
            'lastName' => 'Potter',
            'email' => 'root@example.com',
            'profilePicture' => file_exists($assetsDir . '/img/member/harry_potter.jpg') ? file_get_contents($assetsDir . '/img/member/harry_potter.jpg') : null,
            'roles' => ['ROLE_ADMIN'],
        ]);

        MemberFactory::createOne([
            'firstName' => 'Dark',
            'lastName' => 'Vadore',
            'email' => 'user@example.com',
            'profilePicture' => file_exists($assetsDir . '/img/member/dark_vadore.webp') ? file_get_contents($assetsDir . '/img/member/dark_vadore.webp') : null,
            'roles' => ['ROLE_USER'],
        ]);

        MemberFactory::createOne([
            'firstName' => 'Ceasar',
            'lastName' => 'King',
            'email' => 'organiser@example.com',
            'profilePicture' => file_exists($assetsDir . '/img/member/dark_vadore.webp') ? file_get_contents($assetsDir . '/img/member/ceasar.jpg') : null,
            'roles' => ['ROLE_ORGANISER'],
        ]);

        MemberFactory::createMany(50);
    }
}
