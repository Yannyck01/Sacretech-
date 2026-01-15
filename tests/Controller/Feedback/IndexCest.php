<?php

declare(strict_types=1);

namespace App\Tests\Controller\Feedback;

use App\Factory\EventFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function anonymousCannotAccessFeedbackForm(ControllerTester $I): void
    {
        $event = EventFactory::createOne();
        $I->amOnPage('/event/'.$event->getId().'/feedback/new');
        $I->see('Il faut être connecté');
    }
}
