<?php

declare(strict_types=1);

namespace App\Tests\Controller\Event;

use App\Factory\MemberFactory;
use App\Factory\SponsorFactory;
use App\Tests\Support\ControllerTester;

final class CreateCest
{
    public function _before(ControllerTester $I): void
    {
        MemberFactory::createMany(30);
        SponsorFactory::createMany(5);
    }

    public function formShowsCreateEventPage(ControllerTester $I): void
    {
        $organiser = MemberFactory::createOne([
            'email' => 'organiser@example.com',
            'roles' => ['ROLE_ORGANISER'],
        ]);

        $I->amLoggedInAs($organiser);
        $I->amOnPage('/event/create');
        $I->seeResponseCodeIsSuccessful();
        $I->seeInTitle("Création d'un événement");
        $I->see("Création d'un événement", 'h1');
    }

    public function accessIsRestrictedToAuthenticatedUsers(ControllerTester $I): void
    {
        $I->amOnPage('/event/create');
        $I->seeInCurrentUrl('/login');
    }




}
