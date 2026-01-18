<?php

namespace App\DataFixtures;

use App\Factory\ForumPostFactory;
use App\Factory\ForumTopicFactory;
use App\Factory\MemberFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ForumFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Créer 20 sujets de discussion liés à des membres existants aléatoires
        ForumTopicFactory::createMany(20, function () {
            return [
                'author' => MemberFactory::random(),
            ];
        });

        // Créer 100 réponses distribuées sur les sujets existants
        ForumPostFactory::createMany(100, function () {
            return [
                'author' => MemberFactory::random(),
                'topic' => ForumTopicFactory::random(),
            ];
        });
    }

    public function getDependencies(): array
    {
        return [
            MemberFixtures::class,
        ];
    }
}
