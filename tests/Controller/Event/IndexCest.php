<?php

declare(strict_types=1);

namespace App\Tests\Controller\Event;

use App\Factory\EventFactory;
use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function _before(ControllerTester $I): void
    {
        MemberFactory::createMany(20);
    }

    public function eventsListContainsRightNumberOfEvents(ControllerTester $I): void
    {
        EventFactory::createMany(5);
        $I->amOnPage('/event');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle('Liste des évènements');
        $I->seeNumberOfElements('h1:contains("Liste des évènements")', 1);
    }

    public function clicTestFirstEvent(ControllerTester $I): void
    {
        EventFactory::createMany(5);
        $I->amOnPage('/event');
        $I->seeResponseCodeIsSuccessful();
        $I->click('Voir les détails');
        $I->seeCurrentRouteIs('app_event_show');
    }

    public function eventSortedByDate(ControllerTester $I): void
    {
        EventFactory::createSequence([
            ['name' => 'Futur Loin', 'dateEvent' => new \DateTime('+1 month')],
            ['name' => 'Passé Vieux', 'dateEvent' => new \DateTime('-1 year')],
            ['name' => 'Futur Proche', 'dateEvent' => new \DateTime('+2 days')],
            ['name' => 'Passé Récent', 'dateEvent' => new \DateTime('-1 day')],
        ]);

        $expectedList = [
            'Futur Proche',
            'Futur Loin',
            'Passé Récent',
            'Passé Vieux',
        ];

        $I->amOnPage('/event');
        $I->seeResponseCodeIsSuccessful();
        $actualList = array_map('trim', $I->grabMultiple('.card-title'));
        $I->assertEquals($expectedList, $actualList);
    }

    public function searchFormCanBeFilledAndSent(ControllerTester $I): void
    {
        $I->amOnPage('/event');
        $I->seeResponseCodeIsSuccessful();
        $I->fillField('search', 'qui');
        $I->click('Rechercher');
        $I->seeCurrentRouteIs('app_event');
        $I->seeCurrentUrlMatches('/search=qui/');
    }

    public function searchResultRestrictsEventList(ControllerTester $I): void
    {
        $event1 = EventFactory::new()->create(['name' => 'Somnus qui']);
        $event2 = EventFactory::new()->create(['name' => 'Linusqui']);

        $I->amOnPage('/event?search=qui');
        $I->seeResponseCodeIsSuccessful();

        $namesList = $I->grabMultiple('.card-title');

        $I->assertTrue(in_array($event1->getName(), $namesList), 'Event 1 attendu présent');
        $I->assertTrue(in_array($event2->getName(), $namesList), 'Event 2 attendu présent');

        $I->seeInField('search', 'qui');
    }
}
