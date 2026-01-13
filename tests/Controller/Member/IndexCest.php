<?php

declare(strict_types=1);

namespace App\Tests\Controller\Member;

use App\Factory\MemberFactory;
use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function anonymousIsRedirectedToLoginOnProfile(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $I->amOnPage('/member/'.$member->getId());
        $I->seeInCurrentUrl('/login');
    }

    public function memberForbiddenForNonAdmin(ControllerTester $I): void
    {
        $user = MemberFactory::createOne(['roles' => ['ROLE_USER']]);
        $I->amLoggedInAs($user);
        $I->amOnPage('/member');
        $I->seeResponseCodeIs(403);
    }

    public function memberAccessibleForAdmin(ControllerTester $I): void
    {
        MemberFactory::createMany(3);

        $admin = MemberFactory::new()->create(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($admin);

        $I->amOnPage('/member');
        $I->seeResponseCodeIsSuccessful();
        $I->see('Liste des membres');
    }

}
