<?php

declare(strict_types=1);

namespace App\Tests\Controller\Forum;

use App\Factory\ForumTopicFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function anonymousCanSeeTopicList(ControllerTester $I): void
    {
        ForumTopicFactory::createMany(3);
        $I->amOnPage('/forum/');
        $I->seeResponseCodeIsSuccessful();
    }

    public function topicsSortedByDate(ControllerTester $I): void
    {
        ForumTopicFactory::createSequence([
            ['title' => 'Ancien Lointain', 'createdAt' => new \DateTimeImmutable('-2 months')],
            ['title' => 'Récent',          'createdAt' => new \DateTimeImmutable('-1 day')],
            ['title' => 'Très Récent',     'createdAt' => new \DateTimeImmutable('now')],
            ['title' => 'Ancien Proche',   'createdAt' => new \DateTimeImmutable('-1 week')],
        ]);

        $expectedList = [
            'Très Récent',
            'Récent',
            'Ancien Proche',
            'Ancien Lointain',
        ];

        $I->amOnPage('/forum/');
        $I->seeResponseCodeIsSuccessful();
        $actualList = array_map('trim', $I->grabMultiple('.topic-title'));
        $I->assertEquals($expectedList, $actualList);
    }

}
