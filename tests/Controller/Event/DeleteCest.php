<?php

declare(strict_types=1);

namespace App\Tests\Controller\Event;

use App\Factory\EventFactory;
use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

final class DeleteCest
{
    public function formShowsEventDataBeforeDeleting(ControllerTester $I): void
    {
        $admin = MemberFactory::new()->create([
            'email' => 'admin@example.com',
            'roles' => ['ROLE_ORGANISER'],
        ]);

        $I->amLoggedInAs($admin);

        $event = EventFactory::new()->create([
            'name' => 'Soirée Test',
        ]);

        $I->amOnPage('/event/'.$event->getId().'/delete');
        $I->seeInTitle("Suppression de l'événement Soirée Test");
        $I->see('Voulez-vous supprimer', 'h1');
        $I->see('Soirée Test', 'h1');
    }

    public function accessIsRestrictedToAuthenticatedUsers(ControllerTester $I): void
    {
        $event = EventFactory::new()->create([
            'name' => 'Soirée Test',
        ]);

        $I->amOnPage('/event/'.$event->getId().'/delete');
        $I->seeInCurrentUrl('/login');
    }

}
