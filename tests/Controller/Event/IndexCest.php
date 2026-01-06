<?php

declare(strict_types=1);

namespace App\Tests\Controller\Event;

use App\Entity\Event;
use App\Factory\ContactFactory;
use App\Factory\EventFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function eventsListContainsRightNumberOfEvents(ControllerTester $I): void
    {
        EventFactory::createMany(5);
        $I->amOnPage('/events');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Liste des évènements');
        $I->seeNumberOfElements('h1:contains("Liste des évènements")', 1);
        $I->seeNumberOfElements('ul.contacts a.contact', 5);
    }
}
