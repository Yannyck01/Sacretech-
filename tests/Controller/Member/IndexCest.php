<?php

declare(strict_types=1);

namespace App\Tests\Controller\Member;

use App\Tests\Support\ControllerTester;

final class IndexCest
{
    public function indexRedirectsAnonymousToLogin(ControllerTester $I): void
    {
        $I->amOnPage('/member');
        $I->seeInCurrentUrl('/login');
    }
}
