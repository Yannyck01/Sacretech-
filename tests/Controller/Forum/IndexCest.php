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
}
