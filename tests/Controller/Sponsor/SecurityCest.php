<?php

declare(strict_types=1);

namespace App\Tests\Controller\Sponsor;

use App\Factory\MemberFactory;
use App\Factory\SponsorFactory;
use App\Tests\Support\ControllerTester;

final class SecurityCest
{
    public function adminCanAccessEverything(ControllerTester $I): void
    {
        $sponsor = SponsorFactory::createOne();
        $admin = MemberFactory::createOne(['roles' => ['ROLE_ADMIN']])->_real();
        $I->amLoggedInAs($admin);

        $I->amOnPage('/admin');
        $I->seeResponseCodeIsSuccessful();

        $I->amOnPage('/sponsor/new');
        $I->seeResponseCodeIsSuccessful();
    }

    public function organiserCanAccessSponsorCrudButNotDashboard(ControllerTester $I): void
    {
        $organiser = MemberFactory::createOne(['roles' => ['ROLE_ORGANISER']])->_real();
        $I->amLoggedInAs($organiser);

        $I->amOnPage('/sponsor/new');
        $I->seeResponseCodeIsSuccessful();

        $I->amOnPage('/admin');
        $I->seeResponseCodeIs(403);
    }

    public function simpleUserIsRestricted(ControllerTester $I): void
    {
        $user = MemberFactory::createOne(['roles' => ['ROLE_USER']])->_real();
        $I->amLoggedInAs($user);

        $I->amOnPage('/sponsor/new');
        $I->seeResponseCodeIs(403);

        $I->amOnPage('/admin');
        $I->seeResponseCodeIs(403);
    }
}
