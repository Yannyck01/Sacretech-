<?php

declare(strict_types=1);

namespace App\Tests\Controller\Feedback;

use App\Factory\EventFactory;
use App\Factory\FeedbackFactory;
use App\Factory\MemberFactory;
use App\Factory\RegistrationFactory;
use App\Factory\SponsorFactory;
use App\Tests\Support\ControllerTester;

final class ListCest
{
    public function _before(ControllerTester $I): void
    {
        MemberFactory::createMany(20);
        SponsorFactory::createMany(5);
    }

    public function anyoneCanSeeFeedbackList(ControllerTester $I): void
    {
        SponsorFactory::createMany(5);
        $event = EventFactory::createOne();
        $registrations = RegistrationFactory::createMany(3, ['event' => $event]);

        foreach ($registrations as $reg) {
            FeedbackFactory::createOne([
                'registration' => $reg,
                'comment' => 'Feedback existant',
            ]);
        }

        $I->amOnPage('/event/'.$event->getId().'/feedbacks/list');
        $I->seeResponseCodeIsSuccessful();
        $I->see('Feedback existant');
    }
}
