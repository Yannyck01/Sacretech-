<?php

namespace App\DataFixtures;

use App\Factory\ForumPostFactory;
use App\Factory\ForumReportFactory;
use App\Factory\MemberFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ForumReportFixtures extends Fixture
{

    public function load(ObjectManager $manager): void
    {
        $posts = ForumPostFactory::createMany(10);

        ForumReportFactory::createMany(5, function() {
            return [
                'post' => ForumPostFactory::random(),
                'author' => MemberFactory::random(),
            ];
        });
    }

    public function getDependencies(): array
    {
        return [
            MemberFixtures::class,
            ForumFixtures::class,
        ];
    }
}
