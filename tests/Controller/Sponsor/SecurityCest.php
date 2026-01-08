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
}
