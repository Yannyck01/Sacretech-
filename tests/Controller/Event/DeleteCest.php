<?php

declare(strict_types=1);

namespace App\Tests\Controller\Event;

use App\Factory\EventFactory;
use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

final class DeleteCest
{
    public function _before(ControllerTester $I): void
    {
        MemberFactory::createMany(20);
    }

    public function formShowsEventDataBeforeDeleting(ControllerTester $I): void
    {
        $admin = MemberFactory::createOne([
            'email' => 'admin@example.com',
            'roles' => ['ROLE_ORGANISER'],
        ]);

        $I->amLoggedInAs($admin);

        $event = EventFactory::createOne([
            'name' => 'Soirée Test',
        ]);

        $I->amOnPage('/event/'.$event->getId().'/delete');
        $I->seeInTitle("Suppression de l'événement Soirée Test");
        $I->see("Suppression de l'événement :", 'h1');
        $I->see('Soirée Test', 'h1');
    }

    public function accessIsRestrictedToAuthenticatedUsers(ControllerTester $I): void
    {
        $event = EventFactory::createOne([
            'name' => 'Soirée Test',
        ]);

        $I->amOnPage('/event/'.$event->getId().'/delete');
        $I->seeInCurrentUrl('/login');
    }

    public function accessIsRestrictedToOrganisers(ControllerTester $I): void
    {
        $event = EventFactory::createOne([
            'name' => 'Soirée Test',
        ]);

        $user = MemberFactory::createOne([
            'email' => 'user@example.com',
            'roles' => ['ROLE_USER'],
        ]);

        $I->amLoggedInAs($user);
        $I->amOnPage('/event/'.$event->getId().'/delete');
        $I->seeResponseCodeIs(403);
    }
}
