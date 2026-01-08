<?php

declare(strict_types=1);

namespace App\Tests\Controller\Event;

use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

final class CreateCest
{
    public function formShowsCreateEventPage(ControllerTester $I): void
    {
        $organiser = MemberFactory::createOne([
            'email' => 'organiser@example.com',
            'roles' => ['ROLE_ORGANISER'],
        ]);

        $I->amLoggedInAs($organiser->object());
        $I->amOnPage('/event/create');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle("Création d'un événement");
        $I->see("Création d'un événement", 'h1');
    }


}
