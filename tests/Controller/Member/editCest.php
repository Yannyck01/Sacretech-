<?php

declare(strict_types=1);


namespace App\Tests\Controller\Member;

use App\\Tests\Support\ControllerTester;

final class editCest
{
    public function formShowsContactDataBeforeUpdating(ControllerTester $I): void
    {
        $user = MemberFactory::createOne(['roles' => ['ROLE_ADMIN']])->_real();
        $I->amLoggedInAs($user);

        MemberFactory::createOne([
            'firstName' => 'Delete',
            'lastName' => 'Me',
            'role' => 'ROLE_USER',
            'email' => 'delete.me@example.com'
            'postalCode' => '12345',
            'city' => 'Deletetown',
            'phoneNum' => '06 00 00 00 00'
        ]);
        $I->amOnPage('/member/1/update');
    }

    public function accessIsRestrictedToAuthenticatedUsers(ControllerTester $I): void
    {
        MemberFactory::createOne();

        $I->amOnPage('/member/1/update');

        $I->seeCurrentRouteIs('app_login');
    }

    public function accessIsRestrictedToAdminUsers(ControllerTester $I): void
    {
        MemberFactory::createOne();
        $user = MemberFactory::createOne(['roles' => ['ROLE_USER']])->_real();
        $I->amLoggedInAs($user);

        $I->amOnPage('/member/1/update');
        $I->seeResponseCodeIs(403);
    }

}
