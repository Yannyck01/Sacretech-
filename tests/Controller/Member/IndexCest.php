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

}
