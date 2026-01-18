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

    public function memberCanSeeHisOwnProfile(ControllerTester $I): void
    {
        $member = MemberFactory::createOne(['firstName' => 'Maud', 'lastName' => 'Kauffmann']);
        $I->amLoggedInAs($member);
        $I->amOnPage('/member/'.$member->getId());
        $I->seeResponseCodeIsSuccessful();
        $I->see('Maud');
        $I->see('Kauffmann');
    }

    public function memberCannotSeeAnotherProfile(ControllerTester $I): void
    {
        $m1 = MemberFactory::createOne();
        $m2 = MemberFactory::createOne();
        $I->amLoggedInAs($m1);
        $I->amOnPage('/member/'.$m2->getId());
        $I->seeResponseCodeIs(403);
    }

    public function anonymousCannotAccessEdit(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $I->amOnPage('/member/'.$member->getId().'/edit');
        $I->seeInCurrentUrl('/login');
    }

    public function memberCanEditHisOwnProfile(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $I->amLoggedInAs($member);
        $I->amOnPage('/member/'.$member->getId().'/edit');
        $I->seeResponseCodeIsSuccessful();
        $I->fillField('member[firstName]', 'NewMaud');
        $I->click('Modifier');
        $I->seeCurrentRouteIs('app_member_show', ['id' => $member->getId()]);
    }

    public function memberCannotEditAnotherProfile(ControllerTester $I): void
    {
        $m1 = MemberFactory::createOne();
        $m2 = MemberFactory::createOne();
        $I->amLoggedInAs($m1);
        $I->amOnPage('/member/'.$m2->getId().'/edit');
        $I->seeResponseCodeIs(403);
    }

    public function anonymousCannotAccessChangePassword(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $I->amOnPage('/member/'.$member->getId().'/change-password');
        $I->seeInCurrentUrl('/login');
    }

    public function memberCanChangeHisPassword(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $I->amLoggedInAs($member);
        $I->amOnPage('/member/'.$member->getId().'/change-password');
        $I->fillField('change_password[currentPassword]', 'test01');
        $I->fillField('change_password[newPassword][first]', 'newpass123');
        $I->fillField('change_password[newPassword][second]', 'newpass123');
        $I->click('Enregistrer le nouveau mot de passe');
        $I->seeCurrentRouteIs('app_member_show', ['id' => $member->getId()]);
    }

    public function memberCannotChangeAnotherPassword(ControllerTester $I): void
    {
        $m1 = MemberFactory::createOne();
        $m2 = MemberFactory::createOne();
        $I->amLoggedInAs($m1);
        $I->amOnPage('/member/'.$m2->getId().'/change-password');
        $I->seeResponseCodeIs(403);
    }

    public function anonymousCannotAccessDelete(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $I->amOnPage('/member/'.$member->getId().'/delete');
        $I->seeInCurrentUrl('/login');
    }

    public function memberCanDeleteHisOwnProfile(ControllerTester $I): void
    {
        $member = MemberFactory::createOne();
        $I->amLoggedInAs($member);
        $I->amOnPage('/member/'.$member->getId().'/delete');
        $I->click('Supprimer');

        // On vérifie qu'on arrive sur l'accueil (app_home) et non plus sur la liste des membres
        $I->seeCurrentRouteIs('app_home');
    }
}
