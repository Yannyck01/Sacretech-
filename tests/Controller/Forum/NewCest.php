<?php

declare(strict_types=1);

namespace App\Tests\Controller\Forum;

use App\Tests\Support\ControllerTester;

final class NewCest
{
    public function anonymousIsRedirectedToLogin(ControllerTester $I): void
    {
        $I->amOnPage('/forum/new');
        $I->seeInCurrentUrl('/login');
    }
}
