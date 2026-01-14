<?php

declare(strict_types=1);

namespace App\Tests\Controller\Forum;

use App\Factory\ForumPostFactory;
use App\Factory\ForumTopicFactory;
use App\Tests\Support\ControllerTester;

final class ShowCest
{
    public function anonymousCanSeeTopicDetails(ControllerTester $I): void
    {
        $topic = ForumTopicFactory::createOne();
        ForumPostFactory::createMany(2, ['topic' => $topic]);

        $I->amOnPage('/forum/'.$topic->getId());
        $I->seeResponseCodeIsSuccessful();
        $titles = array_map('trim', $I->grabMultiple('.card-header h1'));
        $I->assertContains($topic->getTitle(), $titles);
    }

}
