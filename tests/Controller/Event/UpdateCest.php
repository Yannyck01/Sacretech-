<?php

declare(strict_types=1);

namespace App\Tests\Controller\Event;

use App\Factory\EventFactory;
use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

final class UpdateCest
{
    public function _before(ControllerTester $I): void
    {
        MemberFactory::createMany(30);
    }
    public function formShowsEventDataBeforeUpdating(ControllerTester $I): void
    {
        $organiser = MemberFactory::createOne([
            'email' => 'organiser@example.com',
            'roles' => ['ROLE_ORGANISER'],
        ]);

        $I->amLoggedInAs($organiser);

        $event = EventFactory::createOne([
            'name' => 'La GameJam',
        ]);

        $I->amOnPage('/event/'.$event->getId().'/update');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle("Édition de l'événement ".$event->getName());
        $I->see("Édition de l'événement ".$event->getName(), 'h1');
    }

    public function accessIsRestrictedToAuthenticatedUsers(ControllerTester $I): void
    {
        $event = EventFactory::createOne([
            'name' => 'GameJam',
        ]);

        $I->amOnPage('/event/'.$event->getId().'/update');
        $I->seeInCurrentUrl('/login');
    }

    public function accessIsRestrictedToOrganisers(ControllerTester $I): void
    {
        $event = EventFactory::createOne([
            'name' => 'Test Event',
        ]);

        $user = MemberFactory::createOne([
            'email' => 'user@example.com',
            'roles' => ['ROLE_USER'],
        ]);

        $I->amLoggedInAs($user);
        $I->amOnPage('/event/'.$event->getId().'/update');
        $I->seeResponseCodeIs(403);
    }

}
