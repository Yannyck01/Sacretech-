<?php

declare(strict_types=1);

namespace App\Tests\Controller\Feedback;

use App\Factory\EventFactory;
use App\Factory\FeedbackFactory;
use App\Factory\MemberFactory;
use App\Factory\RegistrationFactory;
use App\Factory\SponsorFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function _before(ControllerTester $I): void
    {
        MemberFactory::createMany(10);
        SponsorFactory::createMany(5);
    }

    public function listShowsAllFeedbacksForEvent(ControllerTester $I): void
    {
        SponsorFactory::createMany(5);
        $event = EventFactory::createOne();

        $registrations = RegistrationFactory::createMany(2, ['event' => $event]);
        FeedbackFactory::createOne(['registration' => $registrations[0], 'comment' => 'Premier avis']);
        FeedbackFactory::createOne(['registration' => $registrations[1], 'comment' => 'Second avis']);

        $I->amOnPage('/event/'.$event->getId());

        $comments = array_map(function ($text) {
            return trim($text, " \n\r\t\v\0\"");
        }, $I->grabMultiple('.card-text'));

        $I->assertContains('Premier avis', $comments);
        $I->assertContains('Second avis', $comments);
    }

    public function anonymousSeesEmptyMessage(ControllerTester $I): void
    {
        SponsorFactory::createMany(5);
        $event = EventFactory::createOne();

        $I->amOnPage('/event/'.$event->getId());
        $I->see('Aucun avis pour le moment.', '.alert');
    }
}
